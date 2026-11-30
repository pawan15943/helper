<?php

namespace App\Console\Commands;

use App\Models\MenuItem;
use App\Models\ServiceCategory;
use App\Models\Setting;
use App\Models\Tool;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

/**
 * Writes public/js/icons.js: only the Lucide icons the public site uses (instead of all 2,000+ in lucide.min.js).
 * Sources: every word in the site's Blade views, JS and PHP that is an icon name, plus the icons saved in the
 * admin (tools, menus, service categories, settings). Runs again by itself when a tool, menu item or setting is saved.
 */
class BuildIcons extends Command
{
    protected $signature = 'helper:icons';
    protected $description = 'Build public/js/icons.js with only the Lucide icons the site uses';

    public function handle(): int
    {
        $n = self::build();
        $this->info("public/js/icons.js written with {$n} icons");
        return self::SUCCESS;
    }

    public static function build(): int
    {
        $all = json_decode(File::get(resource_path('lucide/icons.json')), true);
        $words = [];

        $files = array_merge(
            File::glob(resource_path('views/*.blade.php')),
            File::glob(resource_path('views/{partials,layouts,tools,services}/*.blade.php'), GLOB_BRACE),
            array_filter(File::glob(public_path('js/{,tools/}*.js'), GLOB_BRACE),
                fn ($f) => !in_array(basename($f), ['lucide.min.js', 'icons.js', 'support.js', 'admin.js', 'admin-dashboard.js'])),
            File::allFiles(app_path()),
        );
        foreach ($files as $f) {
            preg_match_all('/[a-z][a-z0-9]*(?:-[a-z0-9]+)*/', File::get((string) $f), $m);
            $words += array_flip($m[0]);
        }

        try {
            foreach ([...Tool::pluck('icon'), ...MenuItem::pluck('icon'), ...ServiceCategory::pluck('icon')] as $i) if ($i) $words[trim($i)] = 1;
            foreach (Setting::all(['value_en', 'value_hi']) as $s) {
                preg_match_all('/data-lucide=["\']([^"\']+)/', $s->value_en.' '.$s->value_hi, $m);
                $words += array_flip($m[1]);
            }
        } catch (\Throwable) {
            // no database yet (fresh install): code icons are enough; the page loads the full set for anything else
        }

        $used = [];
        foreach (array_keys($words) as $w) {
            $key = str_replace(' ', '', ucwords(str_replace(['-', '_'], ' ', strtolower($w))));
            if (isset($all[$key])) $used[$key] = $all[$key];
        }
        ksort($used);

        $js = str_replace('__ICONS__', json_encode($used, JSON_UNESCAPED_SLASHES), File::get(resource_path('lucide/runtime.js')));
        File::put(public_path('js/icons.js'), $js);
        return count($used);
    }
}
