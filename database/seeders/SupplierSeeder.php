<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suppliers = [
            [
                'name' => 'PT Elektronik Maju',
                'address' => 'Jl. Ahmad Yani No. 100, Jakarta',
                'phone' => '021-1234567',
                'email' => 'info@elektronik-maju.com',
            ],
            [
                'name' => 'CV Furniture Berkah',
                'address' => 'Jl. Sudirman No. 50, Bandung',
                'phone' => '022-7654321',
                'email' => 'contact@furniture-berkah.com',
            ],
            [
                'name' => 'Toko Alat Tulis Sejahtera',
                'address' => 'Jl. Gatot Subroto No. 75, Surabaya',
                'phone' => '031-4567890',
                'email' => 'order@alattulis-sejahtera.com',
            ],
            [
                'name' => 'PT Busana Indonesia',
                'address' => 'Jl. Diponegoro No. 200, Medan',
                'phone' => '061-9876543',
                'email' => 'sales@busana-indonesia.com',
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }
    }
}
