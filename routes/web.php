<?php

use Illuminate\Support\Facades\Route;

$pages = [
    'about-us' => [
        'title' => 'About Us',
        'view' => 'pages.about',
        'description' => 'Learn about BUSIAC (Business Accounting Systems), our story, mission, vision, values, and operations across the United Kingdom and Pakistan.',
    ],
    'services' => [
        'title' => 'Our Services',
        'view' => 'pages.services',
        'description' => 'Explore BUSIAC’s 10 core services: Accounting, Graphic Design, Web Design, Mobile Apps, Web Development, SEO, UX Design, Custom Software, Technical Support, and Digital Marketing.',
    ],
    'portfolio' => [
        'title' => 'Portfolio',
        'view' => 'pages.portfolio',
        'description' => 'Explore BUSIAC capability showcases and solution blueprints across web, mobile, UI/UX, graphic design, custom software, and digital solutions.',
    ],
    'team' => [
        'title' => 'Our Team',
        'view' => 'pages.team',
        'description' => 'Meet the multidisciplinary software, accounting, design, and support teams at BUSIAC across the United Kingdom and Pakistan.',
    ],
    'contact' => [
        'title' => 'Contact Us',
        'view' => 'pages.contact',
        'description' => 'Contact BUSIAC in the United Kingdom and Pakistan by phone (+92302-8585252), email (info@busiac.com), WhatsApp, or online enquiry form.',
    ],
    'start-project' => [
        'title' => 'Start a Project',
        'view' => 'pages.start-project',
        'description' => 'Submit a structured 3-step project brief to start your custom software, accounting, web, mobile, or digital marketing initiative with BUSIAC.',
    ],
    'downloads' => [
        'title' => 'Download Software',
        'view' => 'pages.downloads',
        'description' => 'Browse BUSIAC desktop software, business accounting tools, mobile companions, and productivity utilities.',
    ],
    'coming-soon' => [
        'title' => 'Coming Soon',
        'view' => 'pages.coming-soon',
        'description' => 'Upcoming BUSIAC software releases and platform tools currently in verification.',
    ],
    'privacy-policy' => [
        'title' => 'Privacy Policy',
        'view' => 'pages.privacy-policy',
        'description' => 'Read BUSIAC’s privacy practices for enquiries and website communications.',
    ],
    'terms-and-conditions' => [
        'title' => 'Terms & Conditions',
        'view' => 'pages.terms',
        'description' => 'Review BUSIAC’s website terms and conditions.',
    ],
    'careers' => ['title' => 'Careers', 'view' => 'pages.careers'],
    'blog' => ['title' => 'Ideas & Insights', 'view' => 'pages.blog'],
    'case-studies' => ['title' => 'Case Studies', 'view' => 'pages.case-studies'],
    'resources' => ['title' => 'Resources', 'view' => 'pages.resources'],
    'testimonials' => ['title' => 'Client Feedback', 'view' => 'pages.testimonials'],
    'faqs' => ['title' => 'Frequently Asked Questions', 'view' => 'pages.faqs'],
    'technology' => ['title' => 'Technology & Expertise', 'view' => 'pages.technology'],
    'our-process' => ['title' => 'Our Process', 'view' => 'pages.process'],
    'industries' => ['title' => 'Industries We Serve', 'view' => 'pages.industries'],
    'pricing' => ['title' => 'Engagement Models', 'view' => 'pages.pricing'],
    'cookie-policy' => ['title' => 'Cookie Policy', 'view' => 'pages.legal'],
    'disclaimer' => ['title' => 'Disclaimer', 'view' => 'pages.legal'],
    'accessibility' => ['title' => 'Accessibility Statement', 'view' => 'pages.legal'],
];

Route::get('/', fn () => view('pages.home', [
    'pageTitle' => 'Software Development, Accounting & Digital Solutions',
    'metaDescription' => config('busiac.company.description'),
]))->name('home');

foreach ($pages as $slug => $page) {
    Route::get('/' . $slug, fn () => view($page['view'], [
        'pageTitle' => $page['title'],
        'metaDescription' => $page['description'] ?? config('busiac.company.description'),
    ]))->name(str_replace('-', '.', $slug));
}

Route::get('/services/{slug}', function (string $slug) {
    $services = config('busiac.services');

    abort_unless(isset($services[$slug]), 404);

    return view('pages.service-detail', [
        'slug' => $slug,
        'service' => $services[$slug],
        'pageTitle' => $services[$slug]['name'],
        'metaDescription' => $services[$slug]['description'],
    ]);
})->name('services.show');

Route::get('/portfolio/{slug}', function (string $slug) {
    $portfolio = config('busiac.portfolio');
    $project = $portfolio[$slug] ?? null;

    abort_unless($project !== null, 404);

    return view('pages.project-detail', [
        'slug' => $slug,
        'project' => $project,
        'pageTitle' => $project['title'],
        'metaDescription' => $project['summary'],
    ]);
})->name('portfolio.show');

Route::get('/blog/category/{slug}', fn (string $slug) => view('pages.blog', [
    'pageTitle' => ucwords(str_replace('-', ' ', $slug)),
    'category' => $slug,
]))->name('blog.category');

Route::get('/blog/{slug}', fn (string $slug) => view('pages.article', [
    'pageTitle' => ucwords(str_replace('-', ' ', $slug)),
    'slug' => $slug,
]))->name('blog.show');

Route::get('/resources/{slug}', fn (string $slug) => view('pages.resource-detail', [
    'pageTitle' => ucwords(str_replace('-', ' ', $slug)),
    'slug' => $slug,
]))->name('resources.show');

Route::get('/case-studies/{slug}', fn (string $slug) => view('pages.project-detail', [
    'pageTitle' => ucwords(str_replace('-', ' ', $slug)),
    'slug' => $slug,
]))->name('case-studies.show');

Route::fallback(fn () => response()->view('pages.404', [
    'pageTitle' => 'Page Not Found',
], 404));
