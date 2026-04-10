<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Don't recreate if it exists already (can happen if run twice)
        if (!User::where('email', 'test@example.com')->exists()) {
            User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);
        }

        if (Category::count() === 0) {
            $mens = Category::create(['name' => 'Men\'s Clothing', 'slug' => 'mens-clothing', 'description' => 'Clothes for men']);
            $womens = Category::create(['name' => 'Women\'s Clothing', 'slug' => 'womens-clothing', 'description' => 'Clothes for women']);

            Product::create([
                'category_id' => $mens->id,
                'name' => 'Classic T-Shirt',
                'slug' => 'classic-t-shirt',
                'description' => 'A very nice classic t-shirt.',
                'price' => 19.99,
                'stock' => 100,
            ]);

            Product::create([
                'category_id' => $womens->id,
                'name' => 'Summer Dress',
                'slug' => 'summer-dress',
                'description' => 'A beautiful dress for the summer.',
                'price' => 49.99,
                'stock' => 50,
            ]);
        }
    }
}
