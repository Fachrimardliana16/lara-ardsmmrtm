<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class LegalPageSectionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();
        $rows = [
            [
                'page_slug' => 'privacy',
                'section_key' => 'policy-summary',
                'section_title' => 'Privacy Policy Summary',
                'section_subtitle' => 'How personal data is collected and protected.',
                'body' => 'We process candidate and principal data only for recruitment and operational communication.',
                'cta_label' => null,
                'cta_url' => null,
                'sort_order' => 1,
                'extra' => json_encode(['last_reviewed' => now()->toDateString()]),
            ],
            [
                'page_slug' => 'terms',
                'section_key' => 'terms-summary',
                'section_title' => 'Terms of Service Summary',
                'section_subtitle' => 'Rules for using Ardson Maritime website and services.',
                'body' => 'Use of the platform implies acceptance of process, communication, and legal provisions.',
                'cta_label' => null,
                'cta_url' => null,
                'sort_order' => 1,
                'extra' => json_encode(['last_reviewed' => now()->toDateString()]),
            ],
            [
                'page_slug' => 'mlc-compliance',
                'section_key' => 'mlc-summary',
                'section_title' => 'MLC 2006 Compliance',
                'section_subtitle' => 'Commitment to fair recruitment and placement practice.',
                'body' => 'No recruitment fees charged to seafarers and transparent documentation process.',
                'cta_label' => null,
                'cta_url' => null,
                'sort_order' => 1,
                'extra' => json_encode(['standard' => 'MLC 2006']),
            ],
            [
                'page_slug' => 'sitemap',
                'section_key' => 'sitemap-summary',
                'section_title' => 'Sitemap Overview',
                'section_subtitle' => 'Structured index of all public pages.',
                'body' => 'Used for user navigation and search indexing references.',
                'cta_label' => 'Back to Home',
                'cta_url' => '/',
                'sort_order' => 1,
                'extra' => json_encode(['type' => 'index']),
            ],
            [
                'page_slug' => 'training',
                'section_key' => 'training-summary',
                'section_title' => 'Training & Certification',
                'section_subtitle' => 'Support for competency improvement and endorsement needs.',
                'body' => 'Programs focus on practical readiness for international fleet requirements.',
                'cta_label' => 'Contact Training Desk',
                'cta_url' => '/contact',
                'sort_order' => 1,
                'extra' => json_encode(['programs' => ['STCW Refresh', 'Marlins', 'Endorsements']]),
            ],
            [
                'page_slug' => 'emergency',
                'section_key' => 'emergency-summary',
                'section_title' => 'Emergency Replacement Process',
                'section_subtitle' => 'Rapid replacement support for principals.',
                'body' => 'Emergency channel is prepared for short-notice deployment requirements.',
                'cta_label' => 'Submit Emergency Request',
                'cta_url' => '/principals',
                'sort_order' => 1,
                'extra' => json_encode(['response_target' => '24-72h']),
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
