<?php

namespace Database\Seeders;

use App\Models\Tenants\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0');
        }
        Category::truncate();
        
        $categories = [
            'Électronique',
            'Vêtements',
            'Alimentation',
            'Cosmétiques',
            'Électroménager'
        ];

        foreach ($categories as $category) {
            Category::create(['name' => $category]);
        }
    }
}
