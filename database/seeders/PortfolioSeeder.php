<?php

namespace Database\Seeders;

use App\Models\Certificate;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        Profile::firstOrCreate(
            ['email' => 'rizki_zonata_sawichaksana@teknokrat.ac.id'],
            [
                'full_name' => 'Rizki Zonanta Wicaksana',
                'headline' => 'Mahasiswa Informatika | Web Developer',
                'bio' => 'Saya mahasiswa Informatika di Universitas Teknokrat Indonesia yang tertarik pada pengembangan web dan desain antarmuka. Saya terus belajar membangun pengalaman digital yang responsif dan fungsional.',
                'photo_url' => asset('images/profil.png'),
                'phone' => '0887 0708 2727',
                'github_url' => 'https://github.com/rizkizonantasawichaksana-del',
                'instagram_url' => 'https://www.instagram.com/rizkizonanta.w/',
            ],
        );

        $profile = Profile::where('email', 'rizki_zonata_sawichaksana@teknokrat.ac.id')->firstOrFail();
        if (! $profile->github_url) {
            $profile->forceFill(['github_url' => 'https://github.com/rizkizonantasawichaksana-del'])->save();
        }

        $skills = collect([
            ['HTML5', 'Frontend', 'Intermediate', 'html5'],
            ['CSS3', 'Frontend', 'Intermediate', 'css3'],
            ['JavaScript', 'Frontend', 'Intermediate', 'javascript'],
            ['Tailwind CSS', 'Frontend', 'Intermediate', 'tailwindcss'],
            ['PHP', 'Backend', 'Intermediate', 'php'],
            ['Laravel', 'Backend', 'Intermediate', 'laravel'],
            ['MySQL', 'Database', 'Beginner', 'mysql'],
            ['Git', 'Tools', 'Beginner', 'git'],
        ])->mapWithKeys(function (array $attributes): array {
            $skill = Skill::firstOrCreate(
                ['name' => $attributes[0]],
                ['category' => $attributes[1], 'level' => $attributes[2], 'icon' => $attributes[3]],
            );

            return [$skill->name => $skill];
        });

        $projectSkills = [
            'Nusa Studio' => ['HTML5', 'CSS3', 'JavaScript'],
            'Saku' => ['HTML5', 'CSS3', 'Tailwind CSS'],
            'Forma Objects' => ['PHP', 'Laravel', 'MySQL'],
        ];

        foreach ([
            [
                'title' => 'Nusa Studio',
                'category' => 'Branding',
                'year' => '2025',
                'summary' => 'Identitas visual dengan cerita lokal dan rasa universal.',
                'description' => 'Contoh data proyek untuk latihan portofolio. Ganti dengan deskripsi proyek asli sebelum dipublikasikan.',
                'is_sample' => true,
                'sort_order' => 1,
                'published' => true,
            ],
            [
                'title' => 'Saku',
                'category' => 'UI / UX',
                'year' => '2025',
                'summary' => 'Eksplorasi desain produk untuk pengalaman finansial digital.',
                'description' => 'Contoh data proyek untuk latihan portofolio. Ganti dengan deskripsi proyek asli sebelum dipublikasikan.',
                'is_sample' => true,
                'sort_order' => 2,
                'published' => true,
            ],
            [
                'title' => 'Forma Objects',
                'category' => 'Web',
                'year' => '2024',
                'summary' => 'Pengalaman web untuk produk dan objek keseharian.',
                'description' => 'Contoh data proyek untuk latihan portofolio. Ganti dengan deskripsi proyek asli sebelum dipublikasikan.',
                'is_sample' => true,
                'sort_order' => 3,
                'published' => true,
            ],
        ] as $attributes) {
            $project = Project::firstOrCreate(
                ['title' => $attributes['title']],
                $attributes,
            );
            $project->forceFill(['is_sample' => true])->save();
            $project->skills()->sync(
                collect($projectSkills[$project->title])
                    ->map(fn (string $name): int => $skills[$name]->id)
                    ->all(),
            );
        }

        foreach ([
            [
                'title' => 'Mahasiswa Informatika (contoh)',
                'organization' => 'Universitas Teknokrat Indonesia (contoh)',
                'type' => 'Pendidikan',
                'start_date' => '2026-01-01',
                'is_current' => true,
                'description' => 'Data contoh. Ganti tanggal dan ringkasan dengan riwayat pendidikan yang benar.',
            ],
            [
                'title' => 'Pengembangan proyek web (contoh)',
                'organization' => 'Proyek pribadi (contoh)',
                'type' => 'Organisasi',
                'start_date' => '2026-01-01',
                'end_date' => '2026-12-01',
                'is_current' => false,
                'description' => 'Data contoh. Ganti dengan pengalaman organisasi, magang, atau proyek yang benar.',
            ],
        ] as $attributes) {
            Experience::firstOrCreate(
                ['title' => $attributes['title'], 'organization' => $attributes['organization']],
                [...$attributes, 'is_sample' => true],
            );
        }

        foreach ([
            ['title' => 'Contoh sertifikat pengembangan web', 'issuer' => 'Data contoh — ganti dengan penerbit asli', 'issued_date' => '2025-01-01'],
            ['title' => 'Contoh sertifikat teknologi web', 'issuer' => 'Data contoh — ganti dengan penerbit asli', 'issued_date' => '2025-06-01'],
        ] as $attributes) {
            $values = [...$attributes, 'is_sample' => true, 'published' => true];
            if (Schema::hasColumn('certificates', 'slug')) {
                $values['slug'] = Str::slug($attributes['title']);
            }

            Certificate::firstOrCreate(
                ['title' => $attributes['title'], 'issuer' => $attributes['issuer']],
                $values,
            );
        }
    }
}
