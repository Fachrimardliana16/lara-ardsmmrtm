<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            FrontPagesSeeder::class,
            HomePageSectionsSeeder::class,
            JobsPageSectionsSeeder::class,
            SeafarersPageSectionsSeeder::class,
            PrincipalsPageSectionsSeeder::class,
            InsightsPageSectionsSeeder::class,
            ContactPageSectionsSeeder::class,
            AboutPageSectionsSeeder::class,
            LegalPageSectionsSeeder::class,
        ]);
    }
}
