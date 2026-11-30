<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceCategory extends Model
{
    protected $guarded = [];
    protected $casts = ['is_active' => 'boolean'];

    public function services()
    {
        return $this->hasMany(Service::class)->orderBy('sort')->orderBy('name_en');
    }

    public const ARTS = ['img/services/certificates.svg' => 'Certificates', 'img/services/identity.svg' => 'Identity and family', 'img/services/default.svg' => 'General'];

    /** Banner image: an uploaded photo, or one of the built-in illustrations. */
    public function bannerUrl(): string
    {
        return asset($this->banner ?: 'img/services/default.svg');
    }

    /** Uploaded photos fill the whole banner; the built-in illustrations sit on the colour on the right. */
    public function bannerIsPhoto(): bool
    {
        return str_starts_with((string) $this->banner, 'uploads/');
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', true)->orderBy('sort')->orderBy('id');
    }
}
