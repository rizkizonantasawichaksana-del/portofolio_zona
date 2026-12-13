<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class Project extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'summary',
        'category',
        'year',
        'description',
        'project_url',
        'demo_url',
        'github_url',
        'thumbnail_url',
        'image_path',
        'sort_order',
        'published',
        'is_featured',
        'is_sample',
    ];

    protected function casts(): array
    {
        return [
            'published' => 'boolean',
            'is_featured' => 'boolean',
            'is_sample' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class, 'project_skill')->withTimestamps();
    }

    protected static function booted(): void
    {
        static::saving(function (Project $project) {
            if (Schema::hasColumn($project->getTable(), 'slug') && ! $project->getAttribute('slug')) {
                $project->setAttribute(
                    'slug',
                    substr(Str::slug($project->title), 0, 220).'-'.Str::lower(Str::random(8))
                );
            }

            foreach ([
                'summary' => 'description',
                'project_year' => 'year',
                'contact_url' => 'project_url',
                'is_published' => 'published',
            ] as $legacyColumn => $attribute) {
                if (Schema::hasColumn($project->getTable(), $legacyColumn)) {
                    $project->setAttribute($legacyColumn, $project->getAttribute($attribute));
                }
            }

            if (Schema::hasColumn($project->getTable(), 'summary') && ! $project->summary) {
                $project->summary = Str::limit($project->description ?: $project->title, 250);
            }
        });
    }
}
