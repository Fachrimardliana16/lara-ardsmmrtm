<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class InsightsPageSectionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();
        $rows = [
            [
                'page_slug' => 'insights',
                'section_key' => 'hero',
                'section_title' => 'Maritime Insights',
                'section_subtitle' => 'Career guidance, compliance notes, and industry perspective.',
                'body' => 'Articles are published from admin panel and consumed through API.',
                'cta_label' => 'Read Articles',
                'cta_url' => '/insights',
                'sort_order' => 1,
                'extra' => json_encode(['api_source' => '/api/v1/insights']),
            ],
            [
                'page_slug' => 'insights',
                'section_key' => 'categories',
                'section_title' => 'Insight Categories',
                'section_subtitle' => 'Certifications, career development, and operational updates.',
                'body' => 'Content is grouped for easier browsing and article discovery.',
                'cta_label' => null,
                'cta_url' => null,
                'sort_order' => 2,
                'extra' => json_encode(['tags' => ['Certification', 'Career', 'Operations']]),
            ],
            [
                'page_slug' => 'insights',
                'section_key' => 'newsletter',
                'section_title' => 'Stay Updated',
                'section_subtitle' => 'Receive selected updates directly via newsletter.',
                'body' => 'Newsletter subscriptions are managed with anti-duplicate controls.',
                'cta_label' => 'Subscribe Now',
                'cta_url' => '/contact',
                'sort_order' => 3,
                'extra' => json_encode(['api_source' => '/api/v1/newsletter']),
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
