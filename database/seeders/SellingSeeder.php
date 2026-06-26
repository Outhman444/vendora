<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SellingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $products = \App\Models\Tenants\Product::all();
        $cashierUser = \App\Models\Tenants\User::where('email', 'cashier@admin.com')->first() ?? \App\Models\Tenants\User::first();
        if ($products->count() === 0 || !$cashierUser) return;

        for ($i = 0; $i < 30; $i++) {
            $selling = \App\Models\Tenants\Selling::create([
                'date' => now()->subDays(rand(0, 30)),
                'payed_money' => rand(200000, 500000),
                'user_id' => $cashierUser->id,
            ]);

            $productCount = rand(1, 5);
            for ($j = 0; $j < $productCount; $j++) {
                $product = $products->random();
                $qty = rand(1, 3);

                \App\Models\Tenants\SellingDetail::create([
                    'selling_id' => $selling->id,
                    'product_id' => $product->id,
                    'qty' => $qty,
                    'price' => $product->selling_price,
                ]);
            }
        }
    }
}
