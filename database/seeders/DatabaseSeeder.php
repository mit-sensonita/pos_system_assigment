<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name'      => 'Admin',
            'email'     => 'admin@pos.com',
            'password'  => Hash::make('password'),
            'role'      => 'admin',
            'is_active' => true,
        ]);

        // Cashier
        User::create([
            'name'      => 'Cashier 1',
            'email'     => 'cashier@pos.com',
            'password'  => Hash::make('password'),
            'role'      => 'cashier',
            'is_active' => true,
        ]);

        // Products
        $products = [
            ['name' => 'Burger',       'category' => 'Food',     'price' => 5.99,  'emoji' => '🍔', 'stock' => 50],
            ['name' => 'Pizza',        'category' => 'Food',     'price' => 8.99,  'emoji' => '🍕', 'stock' => 30],
            ['name' => 'Hot Dog',      'category' => 'Food',     'price' => 3.49,  'emoji' => '🌭', 'stock' => 40],
            ['name' => 'Sandwich',     'category' => 'Food',     'price' => 4.99,  'emoji' => '🥪', 'stock' => 35],
            ['name' => 'French Fries', 'category' => 'Food',     'price' => 2.49,  'emoji' => '🍟', 'stock' => 60],
            ['name' => 'Salad',        'category' => 'Food',     'price' => 6.49,  'emoji' => '🥗', 'stock' => 25],
            ['name' => 'Fried Chicken','category' => 'Food',     'price' => 7.49,  'emoji' => '🍗', 'stock' => 30],
            ['name' => 'Noodles',      'category' => 'Food',     'price' => 6.99,  'emoji' => '🍜', 'stock' => 20],
            ['name' => 'Cola',         'category' => 'Drinks',   'price' => 1.99,  'emoji' => '🥤', 'stock' => 100],
            ['name' => 'Orange Juice', 'category' => 'Drinks',   'price' => 2.49,  'emoji' => '🍊', 'stock' => 80],
            ['name' => 'Coffee',       'category' => 'Drinks',   'price' => 3.29,  'emoji' => '☕', 'stock' => 90],
            ['name' => 'Water',        'category' => 'Drinks',   'price' => 0.99,  'emoji' => '💧', 'stock' => 200],
            ['name' => 'Green Tea',    'category' => 'Drinks',   'price' => 2.99,  'emoji' => '🍵', 'stock' => 70],
            ['name' => 'Ice Cream',    'category' => 'Desserts', 'price' => 3.99,  'emoji' => '🍦', 'stock' => 40],
            ['name' => 'Cake Slice',   'category' => 'Desserts', 'price' => 4.49,  'emoji' => '🍰', 'stock' => 20],
            ['name' => 'Donut',        'category' => 'Desserts', 'price' => 2.29,  'emoji' => '🍩', 'stock' => 50],
            ['name' => 'Cookie',       'category' => 'Desserts', 'price' => 1.49,  'emoji' => '🍪', 'stock' => 60],
        ];

        foreach ($products as $p) {
            Product::create(array_merge($p, ['is_active' => true]));
        }
    }
}
