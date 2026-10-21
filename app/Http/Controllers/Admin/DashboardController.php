<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\DailyStat;
use App\Models\Feedback;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\PageView;
use App\Models\Tool;
use App\Models\Visitor;

class DashboardController extends Controller
{
    public function index()
    {
        // last 180 days, zero-filled, so the page can show 7 / 30 / 90 days and compare with the period before
        $from = now()->subDays(179)->startOfDay();
        $rows = DailyStat::where('day', '>=', $from->toDateString())->get()->keyBy(fn ($r) => substr((string) $r->day, 0, 10));
        $series = [];
        for ($d = $from->copy(); $d->lte(now()); $d->addDay()) {
            $k = $d->toDateString();
            $r = $rows[$k] ?? null;
            $series[] = ['d' => $k, 'visitors' => (int) ($r->visitors ?? 0), 'views' => (int) ($r->views ?? 0), 'uses' => (int) ($r->tool_uses ?? 0)];
        }

        $yes = Feedback::where('helpful', true)->count();
        $no = Feedback::where('helpful', false)->count();
        $byCategory = Category::orderBy('sort')->get()->map(fn ($c) => [
            'name' => $c->name_en, 'uses' => (int) Tool::where('category_id', $c->id)->sum('views'), 'tools' => Tool::where('category_id', $c->id)->count(),
        ]);

        return view('admin.dashboard', [
            'series' => $series,
            'totals' => ['visitors' => Visitor::count(), 'views' => (int) PageView::sum('views'), 'uses' => (int) Tool::sum('views')],
            'counts' => ['tools' => Tool::count(), 'live' => Tool::where('is_active', true)->count(), 'categories' => Category::count(), 'pages' => Page::count(), 'menus' => MenuItem::count()],
            'feedbackCount' => Feedback::count(),
            'newFeedback' => Feedback::where('status', 'new')->count(),
            'helpful' => ['yes' => $yes, 'no' => $no, 'pct' => $yes + $no ? (int) round($yes / ($yes + $no) * 100) : null],
            'topPages' => PageView::orderByDesc('views')->limit(5)->get(),
            'byCategory' => $byCategory,
            'top' => Tool::with('category')->orderByDesc('views')->orderBy('sort')->limit(8)->get(),
            'latest' => Feedback::latest()->limit(5)->get(),
        ]);
    }
}
