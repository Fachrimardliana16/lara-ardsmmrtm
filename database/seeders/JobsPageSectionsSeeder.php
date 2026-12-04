<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class JobsPageSectionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();
        $rows = [
            [
                'page_slug' => 'jobs',
                'section_key' => 'hero',
                'section_title' => 'Maritime Vacancies',
                'section_subtitle' => 'Live vacancies for deck and engine professionals.',
                'body' => 'Filter vacancies by department and apply through the verified seafarer form.',
                'cta_label' => 'Register as Seafarer',
                'cta_url' => '/seafarers',
                'sort_order' => 1,
                'extra' => json_encode(['api_source' => '/api/v1/jobs']),
            ],
            [
                'page_slug' => 'jobs',
                'section_key' => 'filters',
                'section_title' => 'Filter by Department',
                'section_subtitle' => 'Switch between all, deck, and engine vacancies.',
                'body' => 'Filter tabs stay in sync with jobs rendered from API.',
                'cta_label' => null,
                'cta_url' => null,
                'sort_order' => 2,
                'extra' => json_encode(['tabs' => ['all', 'deck', 'engine']]),
            ],
            [
                'page_slug' => 'jobs',
                'section_key' => 'compliance-note',
                'section_title' => 'Compliance and Fair Placement',
                'section_subtitle' => 'Zero recruitment fee policy based on MLC 2006.',
                'body' => 'Candidates are selected by qualification, readiness, and principal requirements.',
                'cta_label' => 'Read MLC Compliance',
                'cta_url' => '/mlc-compliance',
                'sort_order' => 3,
                'extra' => json_encode(['badge' => 'MLC 2006']),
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
