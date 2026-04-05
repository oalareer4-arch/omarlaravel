<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
   public function run()
{
    $this->call([
        UserSeeder::class,
    ]);
   
    $categories = [
        ['name' => 'Work', 'color' => 'primary'],
        ['name' => 'Personal', 'color' => 'success'],
        ['name' => 'Urgent', 'color' => 'danger'],
        ['name' => 'Study', 'color' => 'info'],
        ['name' => 'Health', 'color' => 'warning'],
    ];

    foreach ($categories as $category) {
        \App\Models\Category::create($category);
    }
}
}