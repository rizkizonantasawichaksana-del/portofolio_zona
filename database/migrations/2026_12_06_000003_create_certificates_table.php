<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('certificates')) {
            Schema::create('certificates', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('issuer');
                $table->date('issued_at')->nullable();
                $table->string('credential_url')->nullable();
                $table->string('image_path')->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('published')->default(false);
                $table->timestamps();
            });

            return;
        }

        if (! Schema::hasColumn('certificates', 'published')) {
            Schema::table('certificates', function (Blueprint $table) {
                $table->boolean('published')->default(false);
            });
        }

        if (Schema::hasColumn('certificates', 'is_published')) {
            DB::table('certificates')->update(['published' => DB::raw('is_published')]);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('certificates') && ! Schema::hasColumn('certificates', 'slug')) {
            Schema::dropIfExists('certificates');
        }
    }
};
