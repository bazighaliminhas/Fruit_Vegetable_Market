<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            [
                'name' => 'Vegetables',
                'description' => 'Fresh organic vegetables',
                'image' => 'https://images.unsplash.com/photo-1540420773420-3366772f4999?w=800&h=600&fit=crop'
            ],
            [
                'name' => 'Fruits',
                'description' => 'Fresh seasonal fruits',
                'image' => 'https://images.unsplash.com/photo-1619566636858-adf3ef46400b?w=800&h=600&fit=crop'
            ],
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'description' => $category['description'],
                'image' => $category['image'],
                'is_active' => true
            ]);
        }
    }
}
