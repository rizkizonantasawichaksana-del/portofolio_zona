<?php

namespace Tests\Feature;

use App\Models\Certificate;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_portfolio_endpoints_return_expected_data_and_not_found_status(): void
    {
        Profile::create([
            'full_name' => 'Rizki Zonanta Wicaksana',
            'headline' => 'Mahasiswa Informatika',
            'bio' => 'Bio profil.',
            'email' => 'rizki@example.com',
        ]);
        $skill = Skill::create([
            'name' => 'Laravel',
            'category' => 'Backend',
            'level' => 'Intermediate',
        ]);
        $project = Project::create([
            'title' => 'Portfolio API',
            'summary' => 'Contoh proyek.',
            'description' => 'Proyek uji endpoint.',
            'category' => 'Web',
            'published' => true,
        ]);
        $project->skills()->attach($skill);
        Experience::create([
            'title' => 'Mahasiswa',
            'organization' => 'Universitas',
            'type' => 'Pendidikan',
            'start_date' => '2024-01-01',
            'is_current' => true,
        ]);
        Certificate::create([
            'title' => 'Web Basics',
            'issuer' => 'Example Institute',
            'issued_date' => '2025-01-01',
            'published' => true,
        ]);

        $this->getJson('/api/portfolio/profile')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.full_name', 'Rizki Zonanta Wicaksana');
        $this->getJson('/api/portfolio/skills')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Laravel');
        $this->getJson('/api/portfolio/projects')
            ->assertOk()
            ->assertJsonPath('data.0.skills.0.name', 'Laravel');
        $this->getJson('/api/portfolio/projects/'.$project->slug)
            ->assertOk()
            ->assertJsonPath('data.slug', $project->slug);
        $this->getJson('/api/portfolio/projects/does-not-exist')->assertNotFound();
        $this->getJson('/api/portfolio/experiences')
            ->assertOk()
            ->assertJsonPath('data.0.title', 'Mahasiswa');
        $this->getJson('/api/portfolio/certificates')
            ->assertOk()
            ->assertJsonPath('data.0.issued_date', '2025-01-01');
    }

    public function test_contact_endpoint_returns_json_validation_and_sanitized_created_message(): void
    {
        $this->postJson('/api/portfolio/messages', [])
            ->assertUnprocessable()
            ->assertJsonPath('status', 'error')
            ->assertJsonValidationErrors(['sender_name', 'sender_email', 'subject', 'body']);

        $this->postJson('/api/portfolio/messages', [
            'sender_name' => '<b>Rina Sari</b>',
            'sender_email' => 'rina@gmail.com',
            'subject' => '<i>Diskusi</i>',
            'body' => '<p>Saya ingin berdiskusi tentang proyek ini.</p>',
        ])
            ->assertCreated()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.sender_name', 'Rina Sari')
            ->assertJsonPath('data.subject', 'Diskusi');

        $this->assertDatabaseHas('messages', [
            'sender_name' => 'Rina Sari',
            'sender_email' => 'rina@gmail.com',
            'subject' => 'Diskusi',
            'body' => 'Saya ingin berdiskusi tentang proyek ini.',
        ]);
    }
}
