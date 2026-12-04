<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class AboutPageSectionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();
        $rows = [
            [
                'page_slug' => 'about',
                'section_key' => 'hero',
                'section_title' => 'About Ardson Maritime',
                'section_subtitle' => 'Professional crewing partner with practical maritime operations focus.',
                'body' => 'Ardson Maritime supports candidate and principal workflows using integrated website + admin platform.',
                'cta_label' => 'View Vacancies',
                'cta_url' => '/jobs',
                'sort_order' => 1,
                'extra' => json_encode(['founded' => 'Ardson Maritime Career Center']),
            ],
            [
                'page_slug' => 'about',
                'section_key' => 'mission',
                'section_title' => 'Mission and Values',
                'section_subtitle' => 'Safety, transparency, and crew readiness are core principles.',
                'body' => 'Every placement and request flow is designed for speed, compliance, and communication clarity.',
                'cta_label' => null,
                'cta_url' => null,
                'sort_order' => 2,
                'extra' => json_encode(['values' => ['Safety', 'Integrity', 'Service Quality']]),
            ],
            [
                'page_slug' => 'about',
                'section_key' => 'compliance',
                'section_title' => 'Regulatory Commitment',
                'section_subtitle' => 'Aligned with STCW and MLC requirements.',
                'body' => 'Documentation and placement process are managed with compliance-first practices.',
                'cta_label' => 'Read MLC Compliance',
                'cta_url' => '/mlc-compliance',
                'sort_order' => 3,
                'extra' => json_encode(['references' => ['STCW', 'MLC 2006']]),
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
