<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        $projectColumns = [
            'slug' => ! Schema::hasColumn('projects', 'slug'),
            'summary' => ! Schema::hasColumn('projects', 'summary'),
            'thumbnail_url' => ! Schema::hasColumn('projects', 'thumbnail_url'),
            'demo_url' => ! Schema::hasColumn('projects', 'demo_url'),
            'github_url' => ! Schema::hasColumn('projects', 'github_url'),
            'is_featured' => ! Schema::hasColumn('projects', 'is_featured'),
            'is_sample' => ! Schema::hasColumn('projects', 'is_sample'),
        ];

        if (in_array(true, $projectColumns, true)) {
            Schema::table('projects', function (Blueprint $table) use ($projectColumns): void {
                if ($projectColumns['slug']) {
                    $table->string('slug')->nullable()->unique();
                }
                if ($projectColumns['summary']) {
                    $table->string('summary')->nullable();
                }
                if ($projectColumns['thumbnail_url']) {
                    $table->string('thumbnail_url')->nullable();
                }
                if ($projectColumns['demo_url']) {
                    $table->string('demo_url')->nullable();
                }
                if ($projectColumns['github_url']) {
                    $table->string('github_url')->nullable();
                }
                if ($projectColumns['is_featured']) {
                    $table->boolean('is_featured')->default(false);
                }
                if ($projectColumns['is_sample']) {
                    $table->boolean('is_sample')->default(false);
                }
            });
        }

        foreach (DB::table('projects')->select(['id', 'title', 'slug', 'summary'])->orderBy('id')->get() as $project) {
            $updates = [];
            if (! $project->slug) {
                $updates['slug'] = Str::slug($project->title).'-'.$project->id;
            }
            if (! $project->summary) {
                $updates['summary'] = Str::limit($project->description ?? $project->title, 250);
            }
            if ($updates !== []) {
                DB::table('projects')->where('id', $project->id)->update($updates);
            }
        }

        if (! Schema::hasTable('profiles')) {
            Schema::create('profiles', function (Blueprint $table): void {
                $table->id();
                $table->string('full_name');
                $table->string('headline');
                $table->text('bio');
                $table->string('photo_url')->nullable();
                $table->string('cv_url')->nullable();
                $table->string('email');
                $table->string('phone')->nullable();
                $table->string('location')->nullable();
                $table->string('github_url')->nullable();
                $table->string('linkedin_url')->nullable();
                $table->string('instagram_url')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('skills')) {
            Schema::create('skills', function (Blueprint $table): void {
                $table->id();
                $table->string('name');
                $table->enum('category', ['Frontend', 'Backend', 'Database', 'Tools']);
                $table->enum('level', ['Beginner', 'Intermediate', 'Advanced'])->default('Intermediate');
                $table->string('icon')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('project_skill')) {
            Schema::create('project_skill', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('project_id')->constrained()->cascadeOnDelete();
                $table->foreignId('skill_id')->constrained()->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['project_id', 'skill_id']);
            });
        }

        if (! Schema::hasTable('experiences')) {
            Schema::create('experiences', function (Blueprint $table): void {
                $table->id();
                $table->string('title');
                $table->string('organization');
                $table->enum('type', ['Pendidikan', 'Organisasi', 'Magang', 'Kerja']);
                $table->date('start_date');
                $table->date('end_date')->nullable();
                $table->boolean('is_current')->default(false);
                $table->text('description')->nullable();
                $table->boolean('is_sample')->default(false);
                $table->timestamps();
            });
        }

        $certificateColumns = [
            'issued_date' => ! Schema::hasColumn('certificates', 'issued_date'),
            'description' => ! Schema::hasColumn('certificates', 'description'),
            'is_sample' => ! Schema::hasColumn('certificates', 'is_sample'),
        ];

        if (in_array(true, $certificateColumns, true)) {
            Schema::table('certificates', function (Blueprint $table) use ($certificateColumns): void {
                if ($certificateColumns['issued_date']) {
                    $table->date('issued_date')->nullable();
                }
                if ($certificateColumns['description']) {
                    $table->text('description')->nullable();
                }
                if ($certificateColumns['is_sample']) {
                    $table->boolean('is_sample')->default(false);
                }
            });
        }

        if (Schema::hasColumn('certificates', 'issued_at')) {
            DB::table('certificates')
                ->whereNull('issued_date')
                ->whereNotNull('issued_at')
                ->update(['issued_date' => DB::raw('issued_at')]);
        }

        if (! Schema::hasTable('messages')) {
            Schema::create('messages', function (Blueprint $table): void {
                $table->id();
                $table->string('sender_name', 100);
                $table->string('sender_email', 255);
                $table->string('subject', 150);
                $table->text('body');
                $table->boolean('is_read')->default(false);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
        Schema::dropIfExists('experiences');
        Schema::dropIfExists('project_skill');
        Schema::dropIfExists('skills');
        Schema::dropIfExists('profiles');
    }
};
