<?php

namespace Tests\Feature;

use App\Models\ProfileSetting;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminPortfolioApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_admins_can_login_and_use_admin_api(): void
    {
        $user = $this->createAdmin();

        $token = $this->postJson('/api/admin/login', [
            'email' => 'admin@example.test',
            'password' => 'strong-password',
        ])->assertOk()->json('token');

        $this->getJson('/api/admin/projects', [
            'Authorization' => "Bearer {$token}",
        ])->assertOk();

        $this->postJson('/api/admin/login', [
            'email' => 'regular@example.test',
            'password' => 'strong-password',
        ])->assertUnprocessable();

        $this->postJson('/api/admin/logout', [], [
            'Authorization' => "Bearer {$token}",
        ])->assertOk();
    }

    public function test_admin_web_login_protects_dashboard_with_a_server_session(): void
    {
        $admin = $this->createAdmin();

        $response = $this->postJson('/admin/login', [
            'email' => 'admin@example.test',
            'password' => 'strong-password',
        ])->assertOk()->assertJsonStructure(['token', 'user']);

        $this->assertAuthenticatedAs($admin);
        $this->get('/admin')->assertOk()->assertSee('Dashboard admin');

        $this->postJson('/admin/logout')
            ->assertOk()
            ->assertJsonPath('message', 'Berhasil keluar.');

        $this->assertGuest();
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_project_and_certificate_crud_and_public_visibility(): void
    {
        $admin = $this->createAdmin();
        Sanctum::actingAs($admin);

        $projectId = $this->postJson('/api/admin/projects', [
            'title' => 'Portfolio site',
            'category' => 'Web Development',
            'year' => '2026',
            'published' => false,
        ])->assertCreated()->json('id');

        $this->getJson('/api/projects')->assertJsonMissing(['title' => 'Portfolio site']);

        $this->putJson("/api/admin/projects/{$projectId}", [
            'title' => 'Portfolio website',
            'published' => true,
        ])->assertOk()->assertJsonPath('title', 'Portfolio website');

        $this->getJson('/api/projects')->assertJsonFragment(['title' => 'Portfolio website']);

        $certificateId = $this->postJson('/api/admin/certificates', [
            'title' => 'Laravel Basics',
            'issuer' => 'Learning Platform',
            'issued_at' => '2026-01-15',
            'published' => true,
        ])->assertCreated()->json('id');

        $this->getJson('/api/certificates')->assertJsonCount(1)
            ->assertJsonPath('0.issued_at', '2026-01-15');

        $this->deleteJson("/api/admin/projects/{$projectId}")->assertOk();
        $this->deleteJson("/api/admin/certificates/{$certificateId}")->assertOk();
        $this->assertSoftDeleted('projects', ['id' => $projectId]);
        $this->assertDatabaseMissing('certificates', ['id' => $certificateId]);
    }

    public function test_admin_can_restore_a_soft_deleted_project(): void
    {
        Sanctum::actingAs($this->createAdmin());
        $projectId = $this->postJson('/api/admin/projects', [
            'title' => 'Restorable project',
            'category' => 'Web',
        ])->assertCreated()->json('id');

        $this->deleteJson("/api/admin/projects/{$projectId}")->assertOk();
        $this->getJson('/api/admin/projects/trash')
            ->assertOk()
            ->assertJsonFragment(['title' => 'Restorable project']);

        $this->postJson("/api/admin/projects/{$projectId}/restore")
            ->assertOk()
            ->assertJsonPath('title', 'Restorable project');
        $this->assertDatabaseHas('projects', ['id' => $projectId, 'deleted_at' => null]);
    }

    public function test_non_admin_cannot_access_admin_api(): void
    {
        Sanctum::actingAs(User::create([
            'name' => 'Member',
            'email' => 'member@example.test',
            'password' => Hash::make('strong-password'),
        ]));

        $this->getJson('/api/admin/projects')->assertForbidden();
    }

    public function test_admin_can_upload_and_reset_homepage_profile_photo(): void
    {
        Storage::fake('public');
        Sanctum::actingAs($this->createAdmin());

        $this->post('/api/admin/profile-photo', [
            'image' => UploadedFile::fake()->createWithContent(
                'profile.png',
                file_get_contents(public_path('images/profil.png'))
            ),
        ], ['Accept' => 'application/json'])->assertOk();

        $setting = ProfileSetting::firstOrFail();
        Storage::disk('public')->assertExists($setting->profile_photo_path);
        $this->getJson('/api/profile-photo')->assertJsonPath(
            'url',
            Storage::disk('public')->url($setting->profile_photo_path)
        );

        $this->deleteJson('/api/admin/profile-photo')->assertOk();
        $this->assertNull($setting->fresh()->profile_photo_path);
    }

    public function test_admin_flag_cannot_be_set_through_mass_assignment(): void
    {
        $user = User::create([
            'name' => 'Member',
            'email' => 'member@example.test',
            'password' => Hash::make('strong-password'),
            'is_admin' => true,
        ]);

        $this->assertFalse($user->fresh()->is_admin);
    }

    public function test_skills_admin_api_is_protected_and_supports_crud(): void
    {
        $this->getJson('/api/admin/skills')->assertUnauthorized();

        Sanctum::actingAs($this->createAdmin());
        $skillId = $this->postJson('/api/admin/skills', [
            'name' => 'Tailwind CSS',
            'category' => 'Frontend',
            'level' => 'Intermediate',
        ])->assertCreated()->json('id');

        $this->putJson("/api/admin/skills/{$skillId}", ['level' => 'Advanced'])
            ->assertOk()
            ->assertJsonPath('level', 'Advanced');
        $this->deleteJson("/api/admin/skills/{$skillId}")->assertOk();
        $this->assertDatabaseMissing('skills', ['id' => $skillId]);
    }

    public function test_profile_settings_are_admin_only_and_can_be_updated(): void
    {
        $profile = Profile::create([
            'full_name' => 'Portfolio Owner',
            'headline' => 'Web Developer',
            'bio' => 'Original bio',
            'email' => 'owner@example.test',
        ]);

        $this->patchJson('/api/admin/profile', ['github_url' => 'https://github.com/portfolio-owner'])
            ->assertUnauthorized();

        Sanctum::actingAs($this->createAdmin());
        $this->patchJson('/api/admin/profile', [
            'full_name' => 'Portfolio Owner',
            'headline' => 'Web Developer',
            'bio' => 'Updated bio',
            'email' => 'owner@example.test',
            'github_url' => 'https://github.com/portfolio-owner',
        ])->assertOk()
            ->assertJsonPath('data.github_url', 'https://github.com/portfolio-owner')
            ->assertJsonPath('data.bio', 'Updated bio');

        $this->assertSame('https://github.com/portfolio-owner', $profile->fresh()->github_url);
    }

    private function createAdmin(): User
    {
        $user = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => Hash::make('strong-password'),
        ]);
        $user->forceFill(['is_admin' => true])->save();

        return $user;
    }
}
