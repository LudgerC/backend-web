<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $this->call([
            UserSeeder::class,
            FAQSeeder1::class,   
            FAQSeeder2::class,
            FAQSeeder3::class,
            FAQAnswersSeeder1::class,
            FAQAnswersSeeder2::class,
            FAQAnswersSeeder3::class,
            FAQAnswersSeeder4::class,
            FAQAnswersSeeder5::class,
            FAQAnswersSeeder6::class,
            FAQAnswersSeeder7::class,
            FAQAnswersSeeder8::class,
        ]);
    }
}
