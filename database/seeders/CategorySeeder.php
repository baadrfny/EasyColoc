<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Groceries', 'color' => 'green'],
            ['name' => 'Rent', 'color' => 'blue'],
            ['name' => 'Utilities', 'color' => 'yellow'],
            ['name' => 'Internet', 'color' => 'purple'],
            ['name' => 'Transportation', 'color' => 'red'],
            ['name' => 'Entertainment', 'color' => 'pink'],
            ['name' => 'Healthcare', 'color' => 'emerald'],
            ['name' => 'Maintenance', 'color' => 'orange'],
            ['name' => 'Cleaning Supplies', 'color' => 'cyan'],
            ['name' => 'Other', 'color' => 'gray'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
