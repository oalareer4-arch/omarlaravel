<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::create(['name' => 'work', 'color' => '#FF5733']); 
        Category::create(['name' => 'study', 'color' => '#33A1FF']); 
        Category::create(['name' => 'personal', 'color' => '#28B463']); 
        Category::create(['name' => 'payment', 'color' => '#F1C40F']); 
    }
}