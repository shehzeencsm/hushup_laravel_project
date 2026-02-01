<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Order;

class DatabaseSeeder extends Seeder
{
   // database/seeders/DatabaseSeeder.php
public function run()
{
    \App\Models\Product::create([
        'name' => 'Premium Silk Hijab',
        'category' => 'hijab',
        'description' => 'Luxury silk hijab with elegant design',
        'price' => 49.99,
        'stock' => 50,
        'image_url' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?ixlib=rb-4.0.3&auto=format&fit=crop&w=774&q=80'
    ]);
    
    \App\Models\Product::create([
        'name' => 'Embroidered Abaya',
        'category' => 'abaya',
        'description' => 'Black abaya with gold embroidery',
        'price' => 89.99,
        'stock' => 30,
        'image_url' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?ixlib=rb-4.0.3&auto=format&fit=crop&w=774&q=80'
    ]);
    
    \App\Models\Product::create([
        'name' => 'Casual Kaftan',
        'category' => 'kaftaan',
        'description' => 'Comfortable daily wear kaftan',
        'price' => 39.99,
        'stock' => 40,
        'image_url' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?ixlib=rb-4.0.3&auto=format&fit=crop&w=774&q=80'
    ]);
}

}