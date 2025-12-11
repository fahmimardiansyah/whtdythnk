<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Lifestyle', 'slug' => Str::slug('Lifestyle')],
            ['name' => 'Movie', 'slug' => Str::slug('Movie')],
            ['name' => 'Music', 'slug' => Str::slug('Music')],
            ['name' => 'Self Improvement', 'slug' => Str::slug('Self Improvement')],
        ];

        DB::table('categories')->insert($categories);
    }
}
