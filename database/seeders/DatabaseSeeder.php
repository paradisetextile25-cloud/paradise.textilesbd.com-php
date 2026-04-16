<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserProfile;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        $admin = User::create([
            'name'     => 'Admin',
            'email'    => 'admin@paradise.textilesbd.com',
            'password' => Hash::make('admin1234'),
            'role'     => 'admin',
        ]);
        UserProfile::create([
            'user_id'    => $admin->id,
            'first_name' => 'Paradise',
            'last_name'  => 'Admin',
            'phone'      => '+8801700000000',
            'city'       => 'Dhaka',
        ]);

        // Create demo customer
        $customer = User::create([
            'name'     => 'Demo Customer',
            'email'    => 'customer@example.com',
            'password' => Hash::make('password'),
            'role'     => 'user',
        ]);
        UserProfile::create([
            'user_id'    => $customer->id,
            'first_name' => 'Demo',
            'last_name'  => 'Customer',
            'phone'      => '+8801800000000',
            'address'    => '123 Test Street',
            'city'       => 'Chittagong',
        ]);

        // Create categories
        $categories = [
            ['name' => 'Sarees',          'description' => 'Traditional and modern saree collection'],
            ['name' => 'Fabrics',         'description' => 'Premium quality fabrics by the yard'],
            ['name' => 'Kurtis',          'description' => 'Stylish kurtis for all occasions'],
            ['name' => 'Home Textiles',   'description' => 'Bedsheets, curtains, and more'],
            ['name' => 'Kids Collection', 'description' => 'Comfortable clothing for children'],
        ];

        foreach ($categories as $cat) {
            Category::create([
                'name'        => $cat['name'],
                'description' => $cat['description'],
                'is_active'   => true,
                'sort_order'  => 0,
            ]);
        }

        // Create sample products
        $sampleProducts = [
            ['name' => 'Silk Banarasi Saree',     'category' => 'Sarees',    'price' => 4500, 'stock' => 15, 'featured' => true],
            ['name' => 'Cotton Tant Saree',        'category' => 'Sarees',    'price' => 1200, 'stock' => 30, 'featured' => true],
            ['name' => 'Pure Cotton Fabric',       'category' => 'Fabrics',   'price' => 350,  'stock' => 100,'featured' => false],
            ['name' => 'Muslin Fabric (Per Yard)', 'category' => 'Fabrics',   'price' => 800,  'stock' => 50, 'featured' => true],
            ['name' => 'Embroidered Kurti',        'category' => 'Kurtis',    'price' => 950,  'stock' => 25, 'featured' => false],
            ['name' => 'Printed Cotton Kurti',     'category' => 'Kurtis',    'price' => 650,  'stock' => 40, 'featured' => true],
            ['name' => 'King Size Bedsheet Set',   'category' => 'Home Textiles', 'price' => 2200, 'stock' => 20, 'featured' => false],
            ['name' => 'Cotton Kids Pyjama Set',   'category' => 'Kids Collection', 'price' => 480, 'stock' => 35, 'featured' => false],
        ];

        foreach ($sampleProducts as $p) {
            $category = Category::where('name', $p['category'])->first();
            Product::create([
                'category_id'    => $category->id,
                'name'           => $p['name'],
                'description'    => 'Premium quality ' . strtolower($p['name']) . ' from Paradise Textiles. Made with the finest materials for comfort and style.',
                'price'          => $p['price'],
                'sale_price'     => null,
                'stock_quantity' => $p['stock'],
                'is_active'      => true,
                'is_featured'    => $p['featured'],
            ]);
        }
    }
}
