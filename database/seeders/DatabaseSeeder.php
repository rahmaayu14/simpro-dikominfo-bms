<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            ProjectSeeder::class,
            ProjectRegistrationSeeder::class,
            AnnouncementSeeder::class,
            ChatbotNodeSeeder::class,
        ]);
    }
}
