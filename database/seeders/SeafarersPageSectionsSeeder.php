<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class SeafarersPageSectionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();
        $rows = [
            [
                'page_slug' => 'seafarers',
                'section_key' => 'hero',
                'section_title' => 'For Seafarers',
                'section_subtitle' => 'Build your maritime career with verified placement flow.',
                'body' => 'Submit profile, certifications, and CV through secure API registration endpoint.',
                'cta_label' => 'Open Registration Form',
                'cta_url' => '/jobs',
                'sort_order' => 1,
                'extra' => json_encode(['api_source' => '/api/v1/seafarers/register']),
            ],
            [
                'page_slug' => 'seafarers',
                'section_key' => 'requirements',
                'section_title' => 'Basic Requirements',
                'section_subtitle' => 'Prepare required documents before applying.',
                'body' => 'Passport, Seaman Book, BST, and medical certificate are minimum requirements.',
                'cta_label' => null,
                'cta_url' => null,
                'sort_order' => 2,
                'extra' => json_encode(['documents' => ['Passport', "Seaman's Book", 'BST', 'Medical Certificate']]),
            ],
            [
                'page_slug' => 'seafarers',
                'section_key' => 'process',
                'section_title' => 'Placement Process',
                'section_subtitle' => 'Clear and trackable process from screening to deployment.',
                'body' => 'Status updates are managed in admin panel and aligned with seafarer records.',
                'cta_label' => 'Contact Team',
                'cta_url' => '/contact',
                'sort_order' => 3,
                'extra' => json_encode(['steps' => ['Submission', 'Verification', 'Proposal', 'Deployment']]),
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
