<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class ContactPageSectionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();
        $rows = [
            [
                'page_slug' => 'contact',
                'section_key' => 'hero',
                'section_title' => 'Contact Ardson Maritime',
                'section_subtitle' => 'Talk to our crewing team for vacancies and principal requests.',
                'body' => 'Use contact form for general inquiries and operational support.',
                'cta_label' => 'Send Message',
                'cta_url' => '/contact',
                'sort_order' => 1,
                'extra' => json_encode(['api_source' => '/api/v1/contact']),
            ],
            [
                'page_slug' => 'contact',
                'section_key' => 'office',
                'section_title' => 'Office Information',
                'section_subtitle' => 'Central Java office with online support channels.',
                'body' => 'Email, WhatsApp, and maps are provided through dynamic site settings.',
                'cta_label' => null,
                'cta_url' => null,
                'sort_order' => 2,
                'extra' => json_encode(['source' => 'settings.site']),
            ],
            [
                'page_slug' => 'contact',
                'section_key' => 'support-hours',
                'section_title' => 'Support Availability',
                'section_subtitle' => 'Regular support and emergency response windows.',
                'body' => 'Emergency replacement support is available for urgent principal operations.',
                'cta_label' => 'Emergency Support',
                'cta_url' => '/emergency',
                'sort_order' => 3,
                'extra' => json_encode(['hours' => ['Office Hours', 'Emergency Line']]),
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
