<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $createdTable = ! Schema::hasTable('projects');

        if ($createdTable) {
            Schema::create('projects', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('category');
                $table->string('year', 20)->nullable();
                $table->text('description')->nullable();
                $table->string('project_url')->nullable();
                $table->string('image_path')->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('published')->default(false);
                $table->timestamps();
            });

            $now = now();
            DB::table('projects')->insert([
                [
                    'title' => 'Nusa Studio',
                    'category' => 'Branding',
                    'year' => '2025',
                    'description' => 'Identitas visual dengan cerita lokal dan rasa universal.',
                    'sort_order' => 1,
                    'published' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'title' => 'Saku',
                    'category' => 'UI / UX',
                    'year' => '2025',
                    'description' => 'Eksplorasi desain produk untuk pengalaman finansial digital.',
                    'sort_order' => 2,
                    'published' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'title' => 'Forma Objects',
                    'category' => 'Web',
                    'year' => '2024',
                    'description' => 'Pengalaman web untuk produk dan objek keseharian.',
                    'sort_order' => 3,
                    'published' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ]);

            return;
        }

        $addYear = ! Schema::hasColumn('projects', 'year');
        $addDescription = ! Schema::hasColumn('projects', 'description');
        $addProjectUrl = ! Schema::hasColumn('projects', 'project_url');
        $addPublished = ! Schema::hasColumn('projects', 'published');

        if ($addYear || $addDescription || $addProjectUrl || $addPublished) {
            Schema::table('projects', function (Blueprint $table) use ($addYear, $addDescription, $addProjectUrl, $addPublished) {
                if ($addYear) {
                    $table->string('year', 20)->nullable();
                }
                if ($addDescription) {
                    $table->text('description')->nullable();
                }
                if ($addProjectUrl) {
                    $table->string('project_url')->nullable();
                }
                if ($addPublished) {
                    $table->boolean('published')->default(false);
                }
            });
        }

        if (Schema::hasColumn('projects', 'project_year')) {
            DB::table('projects')->whereNotNull('project_year')->update(['year' => DB::raw('project_year')]);
        }
        if (Schema::hasColumn('projects', 'summary')) {
            DB::table('projects')->whereNotNull('summary')->update(['description' => DB::raw('summary')]);
        }
        if (Schema::hasColumn('projects', 'contact_url')) {
            DB::table('projects')->whereNotNull('contact_url')->update(['project_url' => DB::raw('contact_url')]);
        }
        if (Schema::hasColumn('projects', 'is_published')) {
            DB::table('projects')->update(['published' => DB::raw('is_published')]);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('projects') && ! Schema::hasColumn('projects', 'slug')) {
            Schema::dropIfExists('projects');
        }
    }
};
