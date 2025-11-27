<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Laptop Dell XPS 13',
                'description' => 'Laptop premium dengan spesifikasi tinggi',
                'category_id' => 1,
                'quantity' => 15,
                'price' => 15000000,
                'suppliers' => [1 => 50000],
            ],
            [
                'name' => 'Monitor LG 27 Inch',
                'description' => 'Monitor Full HD dengan refresh rate 144Hz',
                'category_id' => 1,
                'quantity' => 20,
                'price' => 2500000,
                'suppliers' => [1 => 2000000],
            ],
            [
                'name' => 'Keyboard Mekanik RGB',
                'description' => 'Keyboard gaming dengan switch mekanik',
                'category_id' => 1,
                'quantity' => 50,
                'price' => 1200000,
                'suppliers' => [1 => 800000],
            ],
            [
                'name' => 'Meja Kantor Modern',
                'description' => 'Meja kantor desain minimalis dengan 3 laci',
                'category_id' => 3,
                'quantity' => 10,
                'price' => 2000000,
                'suppliers' => [2 => 1200000],
            ],
            [
                'name' => 'Kursi Ergonomis',
                'description' => 'Kursi kantor dengan dukungan ergonomis',
                'category_id' => 3,
                'quantity' => 8,
                'price' => 1500000,
                'suppliers' => [2 => 900000],
            ],
            [
                'name' => 'Kertas Fotocopy HVS',
                'description' => 'Kertas putih untuk fotocopy dan printer',
                'category_id' => 4,
                'quantity' => 500,
                'price' => 50000,
                'suppliers' => [3 => 40000],
            ],
            [
                'name' => 'Tinta Printer Canon',
                'description' => 'Tinta asli untuk printer Canon semua tipe',
                'category_id' => 4,
                'quantity' => 100,
                'price' => 150000,
                'suppliers' => [3 => 100000],
            ],
            [
                'name' => 'T-Shirt Katun Premium',
                'description' => 'T-shirt berkualitas dari katun 100%',
                'category_id' => 5,
                'quantity' => 200,
                'price' => 80000,
                'suppliers' => [4 => 50000],
            ],
        ];

        foreach ($products as $productData) {
            $suppliers = $productData['suppliers'];
            unset($productData['suppliers']);

            $product = Product::create($productData);

            // Attach suppliers with unit cost
            $syncData = [];
            foreach ($suppliers as $supplierId => $unitCost) {
                $syncData[$supplierId] = ['unit_cost' => $unitCost];
            }
            $product->suppliers()->sync($syncData);
        }
    }
}
