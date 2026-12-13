# BUSIAC Corporate Website (Laravel frontend)

A Laravel-ready, static-first corporate website frontend for BUSIAC.

## Requirements
- PHP 8.2+
- Composer
- Laravel 11/12 compatible environment
- Node.js 20+ and npm

## Install
1. Create a fresh Laravel project, or use this folder as the project root if you have installed Laravel's standard skeleton.
2. Copy/merge these files into the Laravel project, preserving the folder structure.
3. Run:
   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   npm install
   npm run build
   php artisan serve
   ```
4. Open http://127.0.0.1:8000

This ZIP intentionally does not bundle Laravel's vendor directory or framework source. It contains the complete custom website frontend and Laravel routes/views/assets.

## Branding
The original BUSIAC logo was not attached to this request. The header/footer currently use a clean text-based BUSIAC wordmark. Replace it with your logo at `public/images/logo.svg` (or update the header/footer partial). Keep a transparent SVG or PNG for best results.

## Content integrity
The site uses clearly marked sample portfolio/blog content where company-specific facts were not supplied. Replace sample projects, authors, testimonials, software downloads, social links, office addresses, and any unverified claims before publishing. No fake testimonials, awards, client logos, or business results are presented as verified.

## Frontend forms
Contact, project enquiry, newsletter, and career forms are frontend demonstrations with validation and success feedback. They do not send/store data until connected to a backend or form provider.

## Main routes
Home, About, Services + 36 service detail pages, Portfolio, Blog + categories + article detail, Case Studies, Resources, Team, Careers, Contact, Start Project, Downloads, Technology, Process, Industries, Pricing, Testimonials, FAQs, and legal pages.
