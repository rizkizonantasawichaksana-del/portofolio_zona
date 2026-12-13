<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class Certificate extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'issuer',
        'issued_at',
        'issued_date',
        'credential_url',
        'description',
        'image_path',
        'sort_order',
        'published',
        'is_sample',
    ];

    protected function casts(): array
    {
        return [
            'issued_at' => 'date',
            'issued_date' => 'date',
            'published' => 'boolean',
            'is_sample' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Certificate $certificate): void {
            if (Schema::hasColumn($certificate->getTable(), 'slug') && ! $certificate->slug) {
                $certificate->slug = substr(Str::slug($certificate->title), 0, 220).'-'.Str::lower(Str::random(8));
            }

            if ($certificate->issued_date && ! $certificate->issued_at) {
                $certificate->issued_at = $certificate->issued_date;
            } elseif ($certificate->issued_at && ! $certificate->issued_date) {
                $certificate->issued_date = $certificate->issued_at;
            }

            if (Schema::hasColumn($certificate->getTable(), 'is_published')) {
                $certificate->is_published = $certificate->published;
            }
        });
    }
}
