<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    private array $products = [
        // Food & Grocery
        ['name' => 'Miniket Rice 1kg', 'category' => 'Grocery', 'price' => 70],
        ['name' => 'Fortune Soybean Oil 1L', 'category' => 'Grocery', 'price' => 180],
        ['name' => 'Fresh Atta 2kg', 'category' => 'Grocery', 'price' => 95],
        ['name' => 'Sugar 1kg', 'category' => 'Grocery', 'price' => 120],
        ['name' => 'Lipton Yellow Label Tea 250g', 'category' => 'Grocery', 'price' => 180],
        ['name' => 'Nescafe Classic 50g', 'category' => 'Grocery', 'price' => 190],
        ['name' => 'Pran Mango Juice 1L', 'category' => 'Beverages', 'price' => 85],
        ['name' => 'Milk Vita UHT Milk 1L', 'category' => 'Beverages', 'price' => 80],
        ['name' => 'Coca-Cola 500ml', 'category' => 'Beverages', 'price' => 30],
        ['name' => 'Aqua Mineral Water 500ml', 'category' => 'Beverages', 'price' => 20],
        // Personal Care
        ['name' => 'Lifebuoy Soap 100g', 'category' => 'Personal Care', 'price' => 35],
        ['name' => 'Sunsilk Shampoo 180ml', 'category' => 'Personal Care', 'price' => 180],
        ['name' => 'Closeup Toothpaste 150g', 'category' => 'Personal Care', 'price' => 95],
        ['name' => 'Fogg Deo 150ml', 'category' => 'Personal Care', 'price' => 290],
        // Electronics
        ['name' => 'Symphony V145 Feature Phone', 'category' => 'Electronics', 'price' => 1100],
        ['name' => 'Walton 32" LED TV', 'category' => 'Electronics', 'price' => 18500],
        ['name' => 'Xiaomi Redmi 12C 64GB', 'category' => 'Electronics', 'price' => 11999],
        ['name' => 'Samsung 1TB External HDD', 'category' => 'Electronics', 'price' => 4500],
        ['name' => 'HP DeskJet 2720 Printer', 'category' => 'Electronics', 'price' => 5800],
        // Household
        ['name' => 'ACI Aerosol Insect Spray 400ml', 'category' => 'Household', 'price' => 190],
        ['name' => 'Dettol Floor Cleaner 1L', 'category' => 'Household', 'price' => 250],
        ['name' => 'Tefal Frying Pan 24cm', 'category' => 'Kitchen', 'price' => 1350],
        ['name' => 'RFL Plastic Chair', 'category' => 'Furniture', 'price' => 750],
        // Clothing
        ['name' => 'Men\'s Cotton T-shirt', 'category' => 'Clothing', 'price' => 350],
        ['name' => 'Women\'s Salwar Kameez (Cotton)', 'category' => 'Clothing', 'price' => 1250],
        ['name' => 'Lungi (Standard)', 'category' => 'Clothing', 'price' => 200],
        ['name' => 'Toddler Boy Pant', 'category' => 'Clothing', 'price' => 250],
        // Stationery
        ['name' => 'Matador Ball Pen (Box of 10)', 'category' => 'Stationery', 'price' => 60],
        ['name' => 'A4 Paper 500 Sheets', 'category' => 'Stationery', 'price' => 280],
        ['name' => 'Notebook 200 Pages', 'category' => 'Stationery', 'price' => 80],
        // More items to reach 50: duplicate some categories with different variants
        ['name' => 'Basmati Rice 1kg', 'category' => 'Grocery', 'price' => 130],
        ['name' => 'Rupchanda Soybean Oil 2L', 'category' => 'Grocery', 'price' => 320],
        ['name' => 'Fresh Full Cream Milk Powder 500g', 'category' => 'Grocery', 'price' => 290],
        ['name' => 'Tang Orange 500g', 'category' => 'Beverages', 'price' => 210],
        ['name' => 'Pepsi 1L', 'category' => 'Beverages', 'price' => 70],
        ['name' => 'Lux Soap 150g', 'category' => 'Personal Care', 'price' => 45],
        ['name' => 'Dove Shampoo 200ml', 'category' => 'Personal Care', 'price' => 240],
        ['name' => 'Colgate Toothpaste 200g', 'category' => 'Personal Care', 'price' => 125],
        ['name' => 'Walton Mobile Phone', 'category' => 'Electronics', 'price' => 5900],
        ['name' => 'Samsung Galaxy A14', 'category' => 'Electronics', 'price' => 18999],
        ['name' => 'Godrej Air Freshener 300ml', 'category' => 'Household', 'price' => 160],
        ['name' => 'RFL Plastic Bucket 15L', 'category' => 'Household', 'price' => 220],
        ['name' => 'Cello Non-stick Tawa', 'category' => 'Kitchen', 'price' => 450],
        ['name' => 'Men\'s Formal Shirt', 'category' => 'Clothing', 'price' => 650],
        ['name' => 'Sharee (Cotton)', 'category' => 'Clothing', 'price' => 850],
        ['name' => 'Kids School Bag', 'category' => 'Bags', 'price' => 450],
        ['name' => 'Pencil Box with Stationery', 'category' => 'Stationery', 'price' => 120],
        ['name' => 'Eraser & Sharpner Set', 'category' => 'Stationery', 'price' => 30],
        ['name' => 'Surgical Mask 50pcs', 'category' => 'Health', 'price' => 150],
        ['name' => 'Hand Sanitizer 250ml', 'category' => 'Health', 'price' => 120],
    ];

    public function definition(): array
    {
        $product = $this->faker->unique()->randomElement($this->products);

        return [
            'sku' => strtoupper($this->faker->unique()->bothify('BD-###-???')),
            'name' => $product['name'],
            'description' => $product['name'] . ' – High quality product for daily use in Bangladesh.',
            'barcode' => $this->faker->unique()->numerify('01###########'), // 13 digits
            'price' => $product['price'],
            'status' => 'active',
        ];
    }
}
