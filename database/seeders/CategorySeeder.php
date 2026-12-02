<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            // Pengeluaran
            ['name' => 'Kebutuhan Dapur', 'type' => 'expense', 'monthly_budget' => 2000000],
            ['name' => 'Tagihan & Utilitas', 'type' => 'expense', 'monthly_budget' => 1000000],
            ['name' => 'Transportasi', 'type' => 'expense', 'monthly_budget' => 500000],
            ['name' => 'Makan Out & Hiburan', 'type' => 'expense', 'monthly_budget' => 750000],
            ['name' => 'Lain-lain', 'type' => 'expense', 'monthly_budget' => 500000],

            // Pemasukan & Tabungan
            ['name' => 'Gaji / Pemasukan Utama', 'type' => 'income', 'monthly_budget' => 0],
            ['name' => 'Freelance / Side Income', 'type' => 'income', 'monthly_budget' => 0],
            ['name' => 'Tabungan & Investasi', 'type' => 'expense', 'monthly_budget' => 0],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['name' => $cat['name']], $cat);
        }
    }
}
