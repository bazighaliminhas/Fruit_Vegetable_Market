<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $vegetables = Category::where('slug', 'vegetables')->first();
        $fruits = Category::where('slug', 'fruits')->first();

        // Vegetables with Professional Images
        $vegetableProducts = [
            [
                'name' => 'Tomato',
                'price' => 80,
                'unit' => 'kg',
                'image' => 'https://images.unsplash.com/photo-1592924357228-91a4daadcfea?w=500&h=500&fit=crop',
                'description' => 'Fresh, juicy red tomatoes. Perfect for salads, cooking, and sauces.'
            ],
            [
                'name' => 'Potato',
                'price' => 60,
                'unit' => 'kg',
                'image' => 'https://images.unsplash.com/photo-1518977676601-b53f82aba655?w=500&h=500&fit=crop',
                'description' => 'High-quality potatoes. Great for frying, boiling, and mashing.'
            ],
            [
                'name' => 'Onion',
                'price' => 70,
                'unit' => 'kg',
                'image' => 'https://images.unsplash.com/photo-1508747703725-719777637510?w=500&h=500&fit=crop',
                'description' => 'Fresh red onions. Essential ingredient for every kitchen.'
            ],
            [
                'name' => 'Carrot',
                'price' => 100,
                'unit' => 'kg',
                'image' => 'https://images.unsplash.com/photo-1598170845058-32b9d6a5da37?w=500&h=500&fit=crop',
                'description' => 'Crunchy orange carrots. Rich in vitamins and perfect for salads.'
            ],
            [
                'name' => 'Cucumber',
                'price' => 50,
                'unit' => 'kg',
                'image' => 'https://images.unsplash.com/photo-1604977042946-1eecc30f269e?w=500&h=500&fit=crop',
                'description' => 'Fresh green cucumbers. Crispy and refreshing.'
            ],
            [
                'name' => 'Spinach',
                'price' => 40,
                'unit' => 'bundle',
                'image' => 'https://images.unsplash.com/photo-1576045057995-568f588f82fb?w=500&h=500&fit=crop',
                'description' => 'Fresh organic spinach. Packed with iron and nutrients.'
            ],
            [
                'name' => 'Broccoli',
                'price' => 150,
                'unit' => 'kg',
                'image' => 'https://images.unsplash.com/photo-1459411621453-7b03977f4bfc?w=500&h=500&fit=crop',
                'description' => 'Fresh green broccoli. Rich in vitamins and minerals.'
            ],
            [
                'name' => 'Cauliflower',
                'price' => 120,
                'unit' => 'kg',
                'image' => 'https://images.unsplash.com/photo-1568584711271-61000e4d8c14?w=500&h=500&fit=crop',
                'description' => 'Fresh white cauliflower. Perfect for curries and stir-fries.'
            ],
            [
                'name' => 'Bell Pepper',
                'price' => 180,
                'unit' => 'kg',
                'image' => 'https://images.unsplash.com/photo-1563565375-f3fdfdbefa83?w=500&h=500&fit=crop',
                'description' => 'Colorful bell peppers. Sweet and crunchy.'
            ],
            [
                'name' => 'Cabbage',
                'price' => 50,
                'unit' => 'kg',
                'image' => 'https://images.unsplash.com/photo-1594282486552-05b4d80fbb9f?w=500&h=500&fit=crop',
                'description' => 'Fresh green cabbage. Great for salads and coleslaw.'
            ],
        ];

        // Fruits with Professional Images
        $fruitProducts = [
            [
                'name' => 'Apple',
                'price' => 250,
                'unit' => 'kg',
                'image' => 'https://images.unsplash.com/photo-1560806887-1e4cd0b6cbd6?w=500&h=500&fit=crop',
                'description' => 'Fresh red apples. Crispy, sweet, and healthy.'
            ],
            [
                'name' => 'Banana',
                'price' => 120,
                'unit' => 'dozen',
                'image' => 'https://images.unsplash.com/photo-1571771894821-ce9b6c11b08e?w=500&h=500&fit=crop',
                'description' => 'Fresh yellow bananas. Rich in potassium and energy.'
            ],
            [
                'name' => 'Orange',
                'price' => 200,
                'unit' => 'kg',
                'image' => 'https://images.unsplash.com/photo-1547514701-42782101795e?w=500&h=500&fit=crop',
                'description' => 'Juicy oranges. Packed with Vitamin C.'
            ],
            [
                'name' => 'Mango',
                'price' => 300,
                'unit' => 'kg',
                'image' => 'https://images.unsplash.com/photo-1605027990121-cbae9e0642df?w=500&h=500&fit=crop',
                'description' => 'Sweet Pakistani mangoes. King of fruits.'
            ],
            [
                'name' => 'Grapes',
                'price' => 280,
                'unit' => 'kg',
                'image' => 'https://images.unsplash.com/photo-1599819177626-c0d9c91c6d8d?w=500&h=500&fit=crop',
                'description' => 'Fresh green grapes. Sweet and seedless.'
            ],
            [
                'name' => 'Watermelon',
                'price' => 60,
                'unit' => 'kg',
                'image' => 'https://images.unsplash.com/photo-1587049352846-4a222e784720?w=500&h=500&fit=crop',
                'description' => 'Fresh watermelon. Perfect for summer refreshment.'
            ],
            [
                'name' => 'Strawberry',
                'price' => 400,
                'unit' => 'kg',
                'image' => 'https://images.unsplash.com/photo-1464965911861-746a04b4bca6?w=500&h=500&fit=crop',
                'description' => 'Fresh strawberries. Sweet and delicious.'
            ],
            [
                'name' => 'Pineapple',
                'price' => 150,
                'unit' => 'piece',
                'image' => 'https://images.unsplash.com/photo-1550258987-190a2d41a8ba?w=500&h=500&fit=crop',
                'description' => 'Fresh pineapple. Tropical and sweet.'
            ],
            [
                'name' => 'Pomegranate',
                'price' => 350,
                'unit' => 'kg',
                'image' => 'https://images.unsplash.com/photo-1615485500834-bc10199bc727?w=500&h=500&fit=crop',
                'description' => 'Fresh pomegranates. Rich in antioxidants.'
            ],
            [
                'name' => 'Kiwi',
                'price' => 450,
                'unit' => 'kg',
                'image' => 'https://images.unsplash.com/photo-1585059895524-72359e06133a?w=500&h=500&fit=crop',
                'description' => 'Fresh kiwi fruit. Tangy and nutritious.'
            ],
        ];

        // Insert Vegetables
        foreach ($vegetableProducts as $product) {
            Product::create([
                'category_id' => $vegetables->id,
                'name' => $product['name'],
                'slug' => Str::slug($product['name']),
                'description' => $product['description'],
                'image' => $product['image'],
                'price' => $product['price'],
                'unit' => $product['unit'],
                'stock' => rand(50, 200),
                'is_featured' => rand(0, 1),
                'is_active' => true
            ]);
        }

        // Insert Fruits
        foreach ($fruitProducts as $product) {
            Product::create([
                'category_id' => $fruits->id,
                'name' => $product['name'],
                'slug' => Str::slug($product['name']),
                'description' => $product['description'],
                'image' => $product['image'],
                'price' => $product['price'],
                'unit' => $product['unit'],
                'stock' => rand(50, 200),
                'is_featured' => rand(0, 1),
                'is_active' => true
            ]);
        }
    }
}
