<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Slideshow extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'html_file',
        'css_files',
        'js_files',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'css_files' => 'array',
            'js_files' => 'array',
            'is_active' => 'boolean',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($slideshow) {
            if (empty($slideshow->slug)) {
                $slideshow->slug = Str::slug($slideshow->name);
            }
        });
    }

    public function getHtmlUrlAttribute(): string
    {
        return asset('storage/' . $this->html_file);
    }

    public function getCssUrlsAttribute(): array
    {
        return array_map(fn($file) => asset('storage/' . $file), $this->css_files ?? []);
    }

    public function getJsUrlsAttribute(): array
    {
        return array_map(fn($file) => asset('storage/' . $file), $this->js_files ?? []);
    }
}
