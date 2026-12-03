<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Portfolio extends Model
{
    public const PACKAGES = ['Starter', 'Basic', 'Standar', 'Premium'];

    protected $fillable = [
        'title', 'category', 'package', 'description',
        'image_path', 'link_url', 'sort_order', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderByDesc('id');
    }

    public function imageUrl(): string
    {
        return Storage::disk('uploads')->url($this->image_path);
    }

    /** Kelas CSS label paket di kartu portofolio. */
    public function packageClass(): string
    {
        return match ($this->package) {
            'Standar' => 'std',
            'Premium' => 'prem',
            default => '',
        };
    }
}
