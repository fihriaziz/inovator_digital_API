<?php

namespace Database\Seeders;

use App\Models\InventoryItem;
use App\Models\MarketplaceSkuMapping;
use App\Models\ProductVariant;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $variant = ProductVariant::create(['sku' => 'FIT-VAN']);

        MarketplaceSkuMapping::create([
            'marketplace_sku' => 'FIT05',
            'product_variant_id' => $variant->id,
            'sku_quantity' => 5
        ]);

        InventoryItem::create([
            'product_variant_id' => $variant->id,
            'quantity' => 20
        ]);
    }
}
