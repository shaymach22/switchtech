<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {



        $reviews = [
            
            ['user_id' => 4, 'product_id' => 1,  'rating' => 5, 'comment' => 'Excellent smartphone ! Très rapide, belle qualité d\'écran. Je recommande vivement.',          'created_at' => now()->subDays(12)],
            ['user_id' => 4, 'product_id' => 3,  'rating' => 4, 'comment' => 'Très bon casque, réduction de bruit impressionnante. Confortable pour une longue utilisation.', 'created_at' => now()->subDays(11)],
            ['user_id' => 4, 'product_id' => 5,  'rating' => 4, 'comment' => 'Belle robe, tissu agréable. La couleur est fidèle à la photo.',                                'created_at' => now()->subDays(3)],

            
            ['user_id' => 5, 'product_id' => 2,  'rating' => 5, 'comment' => 'Laptop performant, livraison rapide, emballage soigné. Parfait pour le développement.',        'created_at' => now()->subDays(25)],
            ['user_id' => 5, 'product_id' => 9,  'rating' => 2, 'comment' => 'Qualité décevante par rapport au prix. L\'amorti n\'est pas au rendez-vous.',                  'created_at' => now()->subDays(9)],

            
            ['user_id' => 6, 'product_id' => 8,  'rating' => 5, 'comment' => 'Vélo de grande qualité, léger et très agréable à conduire. Livraison bien emballée.',          'created_at' => now()->subDays(16)],
            ['user_id' => 6, 'product_id' => 9,  'rating' => 4, 'comment' => 'Bon tapis, antidérapant comme promis. Légèrement plus fin qu\'attendu mais correct.',           'created_at' => now()->subDays(15)],

            
            ['user_id' => 7, 'product_id' => 6,  'rating' => 3, 'comment' => 'Veste correcte mais la coupe est un peu large. La qualité du tissu est bonne.',                'created_at' => now()->subDays(1)],
            ['user_id' => 7, 'product_id' => 12, 'rating' => 5, 'comment' => 'Formation très complète et bien expliquée. Les vidéos sont claires. Très satisfait !',         'created_at' => now()],
        ];

        foreach ($reviews as $review) {
            DB::table('reviews')->insert([
                'product_id' => $review['product_id'],
                'user_id'    => $review['user_id'],
                'rating'     => $review['rating'],
                'comment'    => $review['comment'],
                'created_at' => $review['created_at'],
                'updated_at' => $review['created_at'],
            ]);
        }
    }
}
