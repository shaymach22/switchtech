<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {



        $products = [
            
            [
                'seller_id'   => 1,
                'category_id' => 1,
                'title'       => 'Smartphone Samsung Galaxy A55',
                'description' => 'Écran AMOLED 6.6", 128 Go, 8 Go RAM, batterie 5000 mAh. Garantie 1 an.',
                'price'       => 899.00,
                'condition'   => 'Stellar',
                'image_url'   => '/storage/products/smartphone.jpg',
            ],
            [
                'seller_id'   => 1,
                'category_id' => 1,
                'title'       => 'Laptop Dell Inspiron 15',
                'description' => 'Intel Core i5 13e gen, 512 Go SSD, 16 Go RAM, Windows 11.',
                'price'       => 2499.00,
                'condition'   => 'Excellent',
                'image_url'   => '/storage/products/laptop.avif',
            ],
            [
                'seller_id'   => 1,
                'category_id' => 1,
                'title'       => 'Écouteurs Sony WH-1000XM5',
                'description' => 'Réduction de bruit active, 30h d\'autonomie, Bluetooth 5.2.',
                'price'       => 349.00,
                'condition'   => 'Stellar',
                'image_url'   => '/storage/products/ecouteurs.avif',
            ],
            [
                'seller_id'   => 1,
                'category_id' => 1,
                'title'       => 'Tablette iPad 10e génération',
                'description' => '64 Go Wi-Fi, écran Liquid Retina 10.9", puce A14 Bionic.',
                'price'       => 1199.00,
                'condition'   => 'Excellent',
                'image_url'   => '/storage/products/tablette.jpg',
            ],

            
            [
                'seller_id'   => 2,
                'category_id' => 2,
                'title'       => 'Robe d\'été florale',
                'description' => 'Tissu léger 100% coton, motifs floraux, disponible du S au XL.',
                'price'       => 59.90,
                'condition'   => 'Stellar',
                'image_url'   => '/storage/products/robe.webp',
            ],
        ];

        foreach ($products as $product) {
            DB::table('products')->insert([
                ...$product,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
