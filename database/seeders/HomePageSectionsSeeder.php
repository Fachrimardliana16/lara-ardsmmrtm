<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class HomePageSectionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();
        $rows = [
            [
                'page_slug' => 'home',
                'section_key' => 'hero',
                'section_title' => 'Trusted Maritime Career Center',
                'section_subtitle' => 'Connecting skilled seafarers with international principals.',
                'body' => 'Ardson Maritime supports end-to-end crewing from candidate verification to deployment.',
                'cta_label' => 'Explore Vacancies',
                'cta_url' => '/jobs',
                'sort_order' => 1,
                'extra' => json_encode(['background' => 'hero-slide-1']),
            ],
            [
                'page_slug' => 'home',
                'section_key' => 'highlights',
                'section_title' => 'Why choose Ardson Maritime',
                'section_subtitle' => 'Operational discipline, transparent process, and responsive team.',
                'body' => 'We manage candidate screening, document checks, and mobilisation support with measurable standards.',
                'cta_label' => null,
                'cta_url' => null,
                'sort_order' => 2,
                'extra' => json_encode(['cards' => ['Verified Candidates', 'Fast Mobilization', 'MLC-Compliant Process']]),
            ],
            [
                'page_slug' => 'home',
                'section_key' => 'latest-jobs',
                'section_title' => 'Latest Open Vacancies',
                'section_subtitle' => 'Updated jobs from deck and engine departments.',
                'body' => 'Open positions are synchronized with the admin panel and served from API.',
                'cta_label' => 'View all vacancies',
                'cta_url' => '/jobs',
                'sort_order' => 3,
                'extra' => json_encode(['source' => '/api/v1/jobs']),
            ],
            [
                'page_slug' => 'home',
                'section_key' => 'cta-principals',
                'section_title' => 'Need crew support for your fleet?',
                'section_subtitle' => 'Submit crew requests directly from the principals page.',
                'body' => 'Our crewing team prepares qualified candidate proposals with full status tracking.',
                'cta_label' => 'Request Crew',
                'cta_url' => '/principals',
                'sort_order' => 4,
                'extra' => json_encode(['target' => 'crew-request-form']),
            ],
        ];

        foreach ($rows as &$row) {
            $row['created_at'] = $now;
            $row['updated_at'] = $now;
        }
        unset($row);

        DB::table('front_page_sections')->upsert(
            $rows,
            ['page_slug', 'section_key'],
            ['section_title', 'section_subtitle', 'body', 'cta_label', 'cta_url', 'sort_order', 'extra', 'updated_at']
        );
    }
}
