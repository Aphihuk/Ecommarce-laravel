<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed users
        User::create([
            'name' => 'System Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'John Doe',
            'email' => 'user@example.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        // 2. Seed categories
        $cats = ['Electronics', 'Fashion', 'Home & Living', 'Books'];
        foreach ($cats as $cat) {
            Category::create(['category_name' => $cat]);
        }

        // 3. Seed products
        Product::create([
            'title' => 'Stunning Wireless Headphones',
            'description' => 'Premium active noise cancelling wireless headphones with HIFI audio quality and 40 hours battery life.',
            'image' => 'headphones.jpg',
            'category' => 'Electronics',
            'quantity' => 15,
            'price' => 199.00,
            'discount_price' => 149.00,
        ]);

        Product::create([
            'title' => 'Mechanical Gaming Keyboard',
            'description' => 'Tactile RGB back-lit mechanical keyboard with hot-swappable switches and dual-mode connection.',
            'image' => 'keyboard.jpg',
            'category' => 'Electronics',
            'quantity' => 20,
            'price' => 89.00,
            'discount_price' => null,
        ]);

        Product::create([
            'title' => 'Minimalist Leather Wallet',
            'description' => 'Handcrafted slim leather card holder and RFID blocking minimalist wallet for modern life.',
            'image' => 'wallet.jpg',
            'category' => 'Fashion',
            'quantity' => 50,
            'price' => 45.00,
            'discount_price' => 35.00,
        ]);

        Product::create([
            'title' => 'Ergonomic Desk Chair',
            'description' => 'Breathable mesh high-back office chair with adjustable headrest, armrests, and lumber support.',
            'image' => 'chair.jpg',
            'category' => 'Home & Living',
            'quantity' => 10,
            'price' => 299.00,
            'discount_price' => 249.00,
        ]);
    }
}
