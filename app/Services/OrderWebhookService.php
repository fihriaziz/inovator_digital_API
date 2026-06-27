<?php

namespace App\Services;

use App\Models\InventoryItem;
use App\Models\MarketplaceSkuMapping;
use App\Models\Order;
use Exception;
use Illuminate\Support\Facades\DB;

class OrderWebhookService {
    public function processShopeeOrder(array $payload): array
    {
        return DB::transaction(function () use ($payload) {

            $existingOrder = Order::where('order_sn', $payload['order_sn'])->first();
            if ($existingOrder) {
                throw new Exception("Order with SN {$payload['order_sn']} has already been processed.", 409);
            }

            $totalPhysicalItemsDeducted = 0;
            $itemsToProcess = [];

            foreach ($payload['items'] as $item) {
                $mapping = MarketplaceSkuMapping::with('productVariant')
                    ->where('marketplace_sku', $item['marketplace_sku'])
                    ->first();

                if (!$mapping) {
                    throw new Exception("Mapping not found for Marketplace SKU: {$item['marketplace_sku']}", 422);
                }

                $neededQuantity = $mapping->sku_quantity * $item['quantity'];

                $itemsToProcess[] = [
                    'variant_id' => $mapping->product_variant_id,
                    'sku_name'   => $mapping->productVariant->sku,
                    'quantity'   => $neededQuantity
                ];

                $totalPhysicalItemsDeducted += $neededQuantity;
            }

            foreach ($itemsToProcess as $item) {
                $inventory = InventoryItem::where('product_variant_id', $item['variant_id'])
                    ->lockForUpdate()
                    ->first();

                if (!$inventory || $inventory->quantity < $item['quantity']) {
                    $available = $inventory ? $inventory->quantity : 0;
                    throw new Exception(
                        "Insufficient physical stock for variant {$item['sku_name']}. Requested: {$item['quantity']}, Available: {$available}.",
                        422
                    );
                }

                $inventory->decrement('quantity', $item['quantity']);
            }

            $order = Order::create([
                'order_sn' => $payload['order_sn'],
                'status'   => 'processed'
            ]);

            foreach ($itemsToProcess as $item) {
                $order->items()->create([
                    'product_variant_id' => $item['variant_id'],
                    'quantity'           => $item['quantity']
                ]);
            }

            return [
                'order_sn' => $order->order_sn,
                'total_physical_items_deducted' => $totalPhysicalItemsDeducted
            ];
        });
    }
}
