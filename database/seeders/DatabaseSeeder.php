<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\StockMovement;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $seedItems = [
            [
                'sku'           => 'SKU-001',
                'name'          => 'Router Mikrotik RB4011',
                'category'      => 'Networking',
                'unit'          => 'Pcs',
                'min_stock'     => 5,
                'current_stock' => 20,
            ],
            [
                'sku'           => 'SKU-004',
                'name'          => 'Kabel UTP Cat6',
                'category'      => 'Cabling',
                'unit'          => 'Box',
                'min_stock'     => 10,
                'current_stock' => 4,
            ],
            [
                'sku'           => 'SKU-011',
                'name'          => 'Patch Cord SC/UPC',
                'category'      => 'Fiber Optic',
                'unit'          => 'Pcs',
                'min_stock'     => 25,
                'current_stock' => 12,
            ],
        ];

        foreach ($seedItems as $data) {
            $item = Item::firstOrCreate(
                ['sku' => $data['sku']],
                $data
            );

            $refNo = 'SEED-INIT-' . $item->sku;

            StockMovement::firstOrCreate(
                ['reference_no' => $refNo],
                [
                    'item_id'       => $item->id,
                    'type'          => 'in',
                    'qty'           => $item->current_stock,
                    'balance_after' => $item->current_stock,
                    'notes'         => 'Initial stock seed data',
                    'movement_date' => now()->toDateString(),
                ]
            );
        }
    }
}