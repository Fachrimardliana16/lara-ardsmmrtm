<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class PrincipalsPageSectionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();
        $rows = [
            [
                'page_slug' => 'principals',
                'section_key' => 'hero',
                'section_title' => 'For Principals',
                'section_subtitle' => 'Reliable crew recruitment support for shipowners and managers.',
                'body' => 'Submit crew requirements and monitor request status from our admin system.',
                'cta_label' => 'Submit Crew Request',
                'cta_url' => '/principals',
                'sort_order' => 1,
                'extra' => json_encode(['api_source' => '/api/v1/principals/crew-request']),
            ],
            [
                'page_slug' => 'principals',
                'section_key' => 'services',
                'section_title' => 'Service Scope',
                'section_subtitle' => 'Deck, engine, and urgent replacement pipeline.',
                'body' => 'Candidate screening, document compliance, and mobilisation coordination are included.',
                'cta_label' => null,
                'cta_url' => null,
                'sort_order' => 2,
                'extra' => json_encode(['service_tags' => ['Crewing', 'Document Verification', 'Emergency Replacement']]),
            ],
            [
                'page_slug' => 'principals',
                'section_key' => 'emergency-link',
                'section_title' => 'Need urgent replacement?',
                'section_subtitle' => '24/7 emergency support channel is available.',
                'body' => 'Emergency requests are handled with dedicated workflow and rapid coordination.',
                'cta_label' => 'Open Emergency Page',
                'cta_url' => '/emergency',
                'sort_order' => 3,
                'extra' => json_encode(['api_source' => '/api/v1/principals/emergency']),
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
