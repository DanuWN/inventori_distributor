<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Elektronik', 'description' => 'Peralatan elektronik dan gadget'],
            ['name' => 'Peralatan Kantor', 'description' => 'Peralatan untuk kebutuhan kantor'],
            ['name' => 'Furniture', 'description' => 'Perabot dan furnitur'],
            ['name' => 'Alat Tulis', 'description' => 'Alat tulis kantor dan sekolah'],
            ['name' => 'Pakaian', 'description' => 'Pakaian dan aksesori'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
