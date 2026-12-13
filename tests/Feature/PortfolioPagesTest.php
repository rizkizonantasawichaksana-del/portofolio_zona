<?php

namespace Tests\Feature;

use App\Providers\AppServiceProvider;
use Illuminate\Foundation\Vite;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PortfolioPagesTest extends TestCase
{
    public function test_all_portfolio_pages_render_successfully(): void
    {
        $pages = [
            '/' => 'Rizki Zonanta',
            '/karya' => 'Yang sudah',
            '/tentang' => 'Halo,',
            '/kontak' => 'Mari mulai',
            '/jelajahi' => 'Explore',
            '/sertifikat' => 'Sertifikat akan ditambahkan.',
        ];

        foreach ($pages as $path => $content) {
            $this->get($path)
                ->assertOk()
                ->assertSee($content);
        }
    }

    public function test_home_page_has_a_direct_cv_download_link(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('/documents/cv-rizki-zonanta-wicaksana.pdf', false)
            ->assertSee('download', false);
    }

    public function test_home_page_renders_the_interactive_lanyard(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('id="lanyard-stage"', false)
            ->assertSee('id="lanyard-svg"', false)
            ->assertSee('id="id-card"', false)
            ->assertSee('id="portrait-image"', false);
    }

    public function test_latihan_4a_welcome_page_shows_identity_and_active_database(): void
    {
        $databaseName = DB::connection()->getDatabaseName();

        $this->get('/latihan-4a')
            ->assertOk()
            ->assertSee('Rizki Zonanta Wicaksana')
            ->assertSee('24312115')
            ->assertSee('IF 24 Cx')
            ->assertSee('PHP ' . PHP_VERSION)
            ->assertSee('Laravel ' . app()->version())
            ->assertSee($databaseName);
    }

    public function test_production_uses_built_assets_even_if_a_stale_vite_hot_file_exists(): void
    {
        $this->app['env'] = 'production';
        (new AppServiceProvider($this->app))->boot();

        $this->assertSame(
            storage_path('framework/vite-production.hot'),
            $this->app->make(Vite::class)->hotFile()
        );

        $this->get('/admin/login')
            ->assertOk()
            ->assertDontSee('5173')
            ->assertSee('/build/assets/main-')
            ->assertSee('/build/assets/admin-');
    }

    public function test_admin_pages_are_available_only_by_direct_url(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('/admin', false);

        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Login admin');

        $this->get('/admin')
            ->assertRedirect('/admin/login');

        $this->get('/admin/dashboard')
            ->assertRedirect('/admin/login');
    }

    public function test_cors_preflight_only_allows_a_configured_origin(): void
    {
        $allowedOrigin = config('cors.allowed_origins')[0];

        $allowedResponse = $this->call('OPTIONS', '/api/portfolio/projects', [], [], [], [
            'HTTP_ORIGIN' => $allowedOrigin,
            'HTTP_ACCESS_CONTROL_REQUEST_METHOD' => 'GET',
        ]);

        $allowedResponse->assertNoContent();
        $this->assertSame(
            $allowedOrigin,
            $allowedResponse->headers->get('Access-Control-Allow-Origin'),
        );

        $deniedResponse = $this->call('OPTIONS', '/api/portfolio/projects', [], [], [], [
            'HTTP_ORIGIN' => 'https://untrusted.example',
            'HTTP_ACCESS_CONTROL_REQUEST_METHOD' => 'GET',
        ]);

        $this->assertNotSame(
            'https://untrusted.example',
            $deniedResponse->headers->get('Access-Control-Allow-Origin'),
        );
    }
}
