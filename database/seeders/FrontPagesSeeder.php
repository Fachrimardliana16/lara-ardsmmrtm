<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class FrontPagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        $pages = [
            [
                'slug' => 'home',
                'page_name' => 'Home',
                'route_path' => '/',
                'template' => 'pages.index',
                'title' => 'Ardson Maritime Career Center',
                'description' => 'Official front page for Ardson Maritime career center and crew services.',
                'crumb' => 'Home',
                'priority' => 1.0,
                'changefreq' => 'daily',
                'meta' => json_encode(['legacy_path' => '/index.html']),
            ],
            [
                'slug' => 'jobs',
                'page_name' => 'Jobs',
                'route_path' => '/jobs',
                'template' => 'pages.jobs',
                'title' => 'Maritime Vacancies — Ardson Maritime Career Center',
                'description' => 'Verified seafarer vacancies from international principals.',
                'crumb' => 'Open vacancies',
                'priority' => 0.9,
                'changefreq' => 'daily',
                'meta' => json_encode(['legacy_path' => '/jobs.html']),
            ],
            [
                'slug' => 'job',
                'page_name' => 'Job Detail',
                'route_path' => '/job',
                'template' => 'pages.job',
                'title' => 'Vacancy Detail — Ardson Maritime Career Center',
                'description' => 'Detail page for vacancy information and requirements.',
                'crumb' => 'Vacancy detail',
                'priority' => 0.5,
                'changefreq' => 'weekly',
                'meta' => json_encode(['legacy_path' => '/job.html']),
            ],
            [
                'slug' => 'seafarers',
                'page_name' => 'Seafarers',
                'route_path' => '/seafarers',
                'template' => 'pages.seafarers',
                'title' => 'For Seafarers — Ardson Maritime Career Center',
                'description' => 'Registration and placement information for seafarers.',
                'crumb' => 'For seafarers',
                'priority' => 0.9,
                'changefreq' => 'weekly',
                'meta' => json_encode(['legacy_path' => '/seafarers.html']),
            ],
            [
                'slug' => 'principals',
                'page_name' => 'Principals',
                'route_path' => '/principals',
                'template' => 'pages.principals',
                'title' => 'For Principals — Ardson Maritime Crewing Services',
                'description' => 'Crew recruitment services for principals and ship managers.',
                'crumb' => 'For principals',
                'priority' => 0.9,
                'changefreq' => 'weekly',
                'meta' => json_encode(['legacy_path' => '/principals.html']),
            ],
            [
                'slug' => 'emergency',
                'page_name' => 'Emergency',
                'route_path' => '/emergency',
                'template' => 'pages.emergency',
                'title' => 'Emergency Replacement Crew — Ardson Maritime',
                'description' => 'Urgent crew replacement and emergency deployment service.',
                'crumb' => 'Emergency replacement',
                'priority' => 0.8,
                'changefreq' => 'weekly',
                'meta' => json_encode(['legacy_path' => '/emergency.html']),
            ],
            [
                'slug' => 'training',
                'page_name' => 'Training',
                'route_path' => '/training',
                'template' => 'pages.training',
                'title' => 'Training & Certification — Ardson Maritime',
                'description' => 'Training and certification support for seafarers.',
                'crumb' => 'Training',
                'priority' => 0.7,
                'changefreq' => 'monthly',
                'meta' => json_encode(['legacy_path' => '/training.html']),
            ],
            [
                'slug' => 'insights',
                'page_name' => 'Insights',
                'route_path' => '/insights',
                'template' => 'pages.insights',
                'title' => 'Maritime Insight — Ardson Maritime Career Center',
                'description' => 'Maritime career guidance and industry insights.',
                'crumb' => 'Maritime insight',
                'priority' => 0.8,
                'changefreq' => 'weekly',
                'meta' => json_encode(['legacy_path' => '/insights.html']),
            ],
            [
                'slug' => 'insight',
                'page_name' => 'Insight Detail',
                'route_path' => '/insight',
                'template' => 'pages.insight',
                'title' => 'Article — Ardson Maritime Insight',
                'description' => 'Detail page for individual insight article.',
                'crumb' => 'Article',
                'priority' => 0.5,
                'changefreq' => 'weekly',
                'meta' => json_encode(['legacy_path' => '/insight.html']),
            ],
            [
                'slug' => 'about',
                'page_name' => 'About',
                'route_path' => '/about',
                'template' => 'pages.about',
                'title' => 'About Ardson Maritime Career Center',
                'description' => 'Company profile and operating standards.',
                'crumb' => 'About',
                'priority' => 0.6,
                'changefreq' => 'monthly',
                'meta' => json_encode(['legacy_path' => '/about.html']),
            ],
            [
                'slug' => 'contact',
                'page_name' => 'Contact',
                'route_path' => '/contact',
                'template' => 'pages.contact',
                'title' => 'Contact — Ardson Maritime Career Center',
                'description' => 'Contact page for vacancy and crew request inquiries.',
                'crumb' => 'Contact',
                'priority' => 0.7,
                'changefreq' => 'monthly',
                'meta' => json_encode(['legacy_path' => '/contact.html']),
            ],
            [
                'slug' => 'sitemap',
                'page_name' => 'Sitemap',
                'route_path' => '/sitemap',
                'template' => 'pages.sitemap',
                'title' => 'Sitemap — Ardson Maritime Career Center',
                'description' => 'Public sitemap page for all Ardson front pages.',
                'crumb' => 'Sitemap',
                'priority' => 0.3,
                'changefreq' => 'yearly',
                'meta' => json_encode(['legacy_path' => '/sitemap.html']),
            ],
            [
                'slug' => 'privacy',
                'page_name' => 'Privacy',
                'route_path' => '/privacy',
                'template' => 'pages.privacy',
                'title' => 'Privacy Policy — Ardson Maritime',
                'description' => 'Data privacy policy for Ardson Maritime services.',
                'crumb' => 'Privacy policy',
                'priority' => 0.3,
                'changefreq' => 'yearly',
                'meta' => json_encode(['legacy_path' => '/privacy.html']),
            ],
            [
                'slug' => 'terms',
                'page_name' => 'Terms',
                'route_path' => '/terms',
                'template' => 'pages.terms',
                'title' => 'Terms of Service — Ardson Maritime',
                'description' => 'Terms of service for site usage and recruitment services.',
                'crumb' => 'Terms of service',
                'priority' => 0.3,
                'changefreq' => 'yearly',
                'meta' => json_encode(['legacy_path' => '/terms.html']),
            ],
            [
                'slug' => 'mlc-compliance',
                'page_name' => 'MLC Compliance',
                'route_path' => '/mlc-compliance',
                'template' => 'pages.mlc-compliance',
                'title' => 'MLC Compliance — Ardson Maritime',
                'description' => 'MLC 2006 compliance statement and placement commitment.',
                'crumb' => 'MLC compliance',
                'priority' => 0.4,
                'changefreq' => 'yearly',
                'meta' => json_encode(['legacy_path' => '/mlc-compliance.html']),
            ],
        ];

        foreach ($pages as &$page) {
            $page['is_active'] = true;
            $page['created_at'] = $now;
            $page['updated_at'] = $now;
        }
        unset($page);

        DB::table('front_pages')->upsert(
            $pages,
            ['slug'],
            [
                'page_name',
                'route_path',
                'template',
                'title',
                'description',
                'crumb',
                'priority',
                'changefreq',
                'is_active',
                'meta',
                'updated_at',
            ]
        );
    }
}
