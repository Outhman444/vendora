<?php

namespace Database\Seeders;

use App\Models\Tenants\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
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
        Product::truncate();

        // Create 20 products
        $products = Product::factory()->count(20)->create();

        // Assign images
        foreach ($products as $index => $product) {
            $product->update([
                'hero_images' => ['https://picsum.photos/400/400?random=' . $index]
            ]);

            // Create initial stock if needed, though factory might have 'stock' attribute (which is actually computed)
            // Wait, Product model 'stock' is an accessor! We should create Stock model.
            \App\Models\Tenants\Stock::create([
                'product_id' => $product->id,
                'stock' => rand(10, 100),
                'initial_price' => $product->initial_price,
                'selling_price' => $product->selling_price,
                'type' => 'in',
                'is_ready' => 1,
                'date' => now(),
            ]);
        }
    }
}
