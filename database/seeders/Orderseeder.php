<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderSeeder extends Seeder
{
    public function run(): void
    {



        $orders = [
            
            [
                'user_id' => 4,
                'total'   => 1248.00,
                'status'  => 'validated',
                'created_at' => now()->subDays(15),
                'items'   => [
                    ['product_id' => 1, 'quantity' => 1, 'price' => 899.00],
                    ['product_id' => 3, 'quantity' => 1, 'price' => 349.00],
                ],
            ],
            [
                'user_id' => 4,
                'total'   => 149.00,
                'status'  => 'pending',
                'created_at' => now()->subDays(2),
                'items'   => [
                    ['product_id' => 7, 'quantity' => 1, 'price' => 149.00],
                ],
            ],

            
            [
                'user_id' => 5,
                'total'   => 2499.00,
                'status'  => 'validated',
                'created_at' => now()->subDays(30),
                'items'   => [
                    ['product_id' => 2, 'quantity' => 1, 'price' => 2499.00],
                ],
            ],
            [
                'user_id' => 5,
                'total'   => 104.90,
                'status'  => 'cancelled',
                'created_at' => now()->subDays(10),
                'items'   => [
                    ['product_id' => 5, 'quantity' => 1, 'price' => 59.90],
                    ['product_id' => 9, 'quantity' => 1, 'price' => 45.00],
                ],
            ],

            
            [
                'user_id' => 6,
                'total'   => 3245.00,
                'status'  => 'validated',
                'created_at' => now()->subDays(20),
                'items'   => [
                    ['product_id' => 8, 'quantity' => 1, 'price' => 3200.00],
                    ['product_id' => 9, 'quantity' => 1, 'price' => 45.00],
                ],
            ],

            
            [
                'user_id' => 7,
                'total'   => 1039.80,
                'status'  => 'pending',
                'created_at' => now()->subDays(1),
                'items'   => [
                    ['product_id' => 6,  'quantity' => 2, 'price' => 89.00],
                    ['product_id' => 10, 'quantity' => 1, 'price' => 520.00],
                    ['product_id' => 5,  'quantity' => 1, 'price' => 59.90],
                    ['product_id' => 12, 'quantity' => 1, 'price' => 199.00],
                ],
            ],
        ];

        foreach ($orders as $orderData) {
            $items = $orderData['items'];
            unset($orderData['items']);

            $orderId = DB::table('orders')->insertGetId([
                'user_id'    => $orderData['user_id'],
                'total'      => $orderData['total'],
                'status'     => $orderData['status'],
                'created_at' => $orderData['created_at'],
                'updated_at' => $orderData['created_at'],
            ]);

            foreach ($items as $item) {
                DB::table('order_items')->insert([
                    'order_id'   => $orderId,
                    'product_id' => $item['product_id'],
                    'quantity'   => $item['quantity'],
                    'price'      => $item['price'],
                    'created_at' => $orderData['created_at'],
                    'updated_at' => $orderData['created_at'],
                ]);
            }
        }
    }
}
