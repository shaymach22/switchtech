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
            ['name' => 'Électronique',      'slug' => 'electronique'],
            ['name' => 'Vêtements & Mode',  'slug' => 'vetements-mode'],
            ['name' => 'Maison & Jardin',   'slug' => 'maison-jardin'],
            ['name' => 'Livres & Éducation','slug' => 'livres-education'],
            ['name' => 'Sport & Loisirs',   'slug' => 'sport-loisirs'],
            ['name' => 'Beauté & Santé',    'slug' => 'beaute-sante'],
            ['name' => 'Alimentation',      'slug' => 'alimentation'],
            ['name' => 'Services',          'slug' => 'services'],
        ];

        foreach ($categories as $category) {
            DB::table('categories')->insert([
                ...$category,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
