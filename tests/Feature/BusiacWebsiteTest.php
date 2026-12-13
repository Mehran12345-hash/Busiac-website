<?php

namespace Tests\Feature;

use Tests\TestCase;

class BusiacWebsiteTest extends TestCase
{
    public function test_core_pages_render_successfully_with_original_logo_and_navigation(): void
    {
        $routes = [
            '/',
            '/about-us',
            '/services',
            '/portfolio',
            '/team',
            '/contact',
            '/start-project',
            '/downloads',
            '/coming-soon',
            '/privacy-policy',
            '/terms-and-conditions',
            '/testimonials',
            '/technology',
            '/our-process',
            '/faqs',
        ];

        foreach ($routes as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200);
            $response->assertSee('images/busiac-logo.jpg', false);
            $response->assertSee('Start a Project');
            $response->assertSee('Download Software');
            $response->assertSee('info@busiac.com');
            $response->assertSee('+92302-8585252');
        }
    }

    public function test_homepage_contains_all_ten_core_services_and_schema(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('application/ld+json', false);

        foreach (config('busiac.core_service_slugs') as $slug) {
            $service = config('busiac.services')[$slug];
            $response->assertSee($service['name']);
            $response->assertSee('/services/' . $slug);
        }
    }

    public function test_all_ten_seo_service_detail_pages_return_200(): void
    {
        foreach (config('busiac.core_service_slugs') as $slug) {
            $service = config('busiac.services')[$slug];
            $response = $this->get('/services/' . $slug);
            $response->assertStatus(200);
            $response->assertSee($service['name']);
            $response->assertSee('Request This Service');
        }
    }

    public function test_all_portfolio_detail_pages_return_200(): void
    {
        foreach (config('busiac.portfolio') as $slug => $project) {
            $response = $this->get('/portfolio/' . $slug);
            $response->assertStatus(200);
            $response->assertSee($project['title']);
            $response->assertSee($project['category']);
        }
    }

    public function test_unknown_route_returns_custom_404_page(): void
    {
        $response = $this->get('/this-page-does-not-exist-busiac');
        $response->assertStatus(404);
        $response->assertSee('Error 404');
        $response->assertSee('Back to Home');
    }

    public function test_all_configured_image_assets_exist_in_public_directory(): void
    {
        $this->assertFileExists(public_path('images/busiac-logo.jpg'));
        $this->assertFileExists(public_path('images/hero-studio.jpg'));
        $this->assertFileExists(public_path('images/about-studio.jpg'));
        $this->assertFileExists(public_path('robots.txt'));
        $this->assertFileExists(public_path('sitemap.xml'));

        foreach (config('busiac.services') as $service) {
            if (!empty($service['image'])) {
                $this->assertFileExists(public_path($service['image']));
            }
        }

        foreach (config('busiac.portfolio') as $project) {
            $this->assertFileExists(public_path($project['image']));
        }
    }
}
