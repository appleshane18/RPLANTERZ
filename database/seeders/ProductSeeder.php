<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Inventory;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $branches = Branch::all();

        // Demo catalog for RBS Planterz Agri-Supply (POS / inventory demos)
        $products = [
            // Fertilizer
            [
                'barcode' => '4800001000011',
                'name' => 'Urea Fertilizer (46-0-0) 50kg',
                'category' => 'Fertilizer',
                'cost_price' => 1200.00,
                'markup_percentage' => 20.00,
                'selling_price' => 1440.00,
                'unit_of_measure' => 'bag',
                'description' => '50kg sack urea fertilizer',
                'qty' => 40,
                'reorder_level' => 10,
            ],
            [
                'barcode' => '4800001000042',
                'name' => 'Complete Fertilizer (14-14-14) 50kg',
                'category' => 'Fertilizer',
                'cost_price' => 1350.00,
                'markup_percentage' => 18.00,
                'selling_price' => 1593.00,
                'unit_of_measure' => 'bag',
                'description' => '50kg complete NPK fertilizer',
                'qty' => 35,
                'reorder_level' => 10,
            ],
            [
                'barcode' => '4800001000059',
                'name' => 'Ammonium Sulfate (21-0-0) 50kg',
                'category' => 'Fertilizer',
                'cost_price' => 980.00,
                'markup_percentage' => 20.00,
                'selling_price' => 1176.00,
                'unit_of_measure' => 'bag',
                'description' => '50kg ammonium sulfate',
                'qty' => 28,
                'reorder_level' => 8,
            ],
            [
                'barcode' => '4800001000066',
                'name' => 'Muriate of Potash (0-0-60) 50kg',
                'category' => 'Fertilizer',
                'cost_price' => 1550.00,
                'markup_percentage' => 18.00,
                'selling_price' => 1829.00,
                'unit_of_measure' => 'bag',
                'description' => '50kg potash fertilizer',
                'qty' => 22,
                'reorder_level' => 6,
            ],
            [
                'barcode' => '4800001000073',
                'name' => 'Organic Vermicast 25kg',
                'category' => 'Fertilizer',
                'cost_price' => 320.00,
                'markup_percentage' => 35.00,
                'selling_price' => 432.00,
                'unit_of_measure' => 'bag',
                'description' => '25kg organic vermicast soil conditioner',
                'qty' => 50,
                'reorder_level' => 12,
            ],

            // Seeds
            [
                'barcode' => '4800001000028',
                'name' => 'Hybrid Corn Seeds 5kg',
                'category' => 'Seeds',
                'cost_price' => 950.00,
                'markup_percentage' => 25.00,
                'selling_price' => 1187.50,
                'unit_of_measure' => 'pack',
                'description' => '5kg pack hybrid corn seeds',
                'qty' => 30,
                'reorder_level' => 8,
            ],
            [
                'barcode' => '4800001000080',
                'name' => 'NSIC Rc222 Rice Seeds 40kg',
                'category' => 'Seeds',
                'cost_price' => 1800.00,
                'markup_percentage' => 15.00,
                'selling_price' => 2070.00,
                'unit_of_measure' => 'bag',
                'description' => 'Certified inbred rice seeds',
                'qty' => 18,
                'reorder_level' => 5,
            ],
            [
                'barcode' => '4800001000097',
                'name' => 'Eggplant Seeds (Long Purple) 10g',
                'category' => 'Seeds',
                'cost_price' => 45.00,
                'markup_percentage' => 60.00,
                'selling_price' => 72.00,
                'unit_of_measure' => 'pack',
                'description' => '10g vegetable seed pack',
                'qty' => 80,
                'reorder_level' => 20,
            ],
            [
                'barcode' => '4800001000103',
                'name' => 'Tomato Seeds (Improved Pope) 5g',
                'category' => 'Seeds',
                'cost_price' => 38.00,
                'markup_percentage' => 65.00,
                'selling_price' => 62.70,
                'unit_of_measure' => 'pack',
                'description' => '5g tomato seed pack',
                'qty' => 75,
                'reorder_level' => 20,
            ],
            [
                'barcode' => '4800001000110',
                'name' => 'Okra Seeds 20g',
                'category' => 'Seeds',
                'cost_price' => 28.00,
                'markup_percentage' => 70.00,
                'selling_price' => 47.60,
                'unit_of_measure' => 'pack',
                'description' => '20g okra seed pack',
                'qty' => 90,
                'reorder_level' => 25,
            ],

            // Crop Protection
            [
                'barcode' => '4800001000035',
                'name' => 'Glyphosate Herbicide 1L',
                'category' => 'Crop Protection',
                'cost_price' => 280.00,
                'markup_percentage' => 30.00,
                'selling_price' => 364.00,
                'unit_of_measure' => 'bottle',
                'description' => '1L agricultural herbicide',
                'qty' => 45,
                'reorder_level' => 12,
            ],
            [
                'barcode' => '4800001000127',
                'name' => '2,4-D Amine Herbicide 1L',
                'category' => 'Crop Protection',
                'cost_price' => 210.00,
                'markup_percentage' => 30.00,
                'selling_price' => 273.00,
                'unit_of_measure' => 'bottle',
                'description' => '1L selective herbicide',
                'qty' => 40,
                'reorder_level' => 10,
            ],
            [
                'barcode' => '4800001000134',
                'name' => 'Cypermethrin Insecticide 500ml',
                'category' => 'Crop Protection',
                'cost_price' => 185.00,
                'markup_percentage' => 35.00,
                'selling_price' => 249.75,
                'unit_of_measure' => 'bottle',
                'description' => '500ml broad-spectrum insecticide',
                'qty' => 55,
                'reorder_level' => 15,
            ],
            [
                'barcode' => '4800001000141',
                'name' => 'Mancozeb Fungicide 500g',
                'category' => 'Crop Protection',
                'cost_price' => 160.00,
                'markup_percentage' => 35.00,
                'selling_price' => 216.00,
                'unit_of_measure' => 'pack',
                'description' => '500g wettable powder fungicide',
                'qty' => 48,
                'reorder_level' => 12,
            ],
            [
                'barcode' => '4800001000158',
                'name' => 'Carbaryl Insecticide 250g',
                'category' => 'Crop Protection',
                'cost_price' => 95.00,
                'markup_percentage' => 40.00,
                'selling_price' => 133.00,
                'unit_of_measure' => 'pack',
                'description' => '250g insecticide powder',
                'qty' => 60,
                'reorder_level' => 15,
            ],

            // Feeds
            [
                'barcode' => '4800001000165',
                'name' => 'Hog Starter Feeds 50kg',
                'category' => 'Animal Feeds',
                'cost_price' => 1450.00,
                'markup_percentage' => 12.00,
                'selling_price' => 1624.00,
                'unit_of_measure' => 'bag',
                'description' => '50kg hog starter mash',
                'qty' => 25,
                'reorder_level' => 8,
            ],
            [
                'barcode' => '4800001000172',
                'name' => 'Chicken Layer Feeds 50kg',
                'category' => 'Animal Feeds',
                'cost_price' => 1380.00,
                'markup_percentage' => 12.00,
                'selling_price' => 1545.60,
                'unit_of_measure' => 'bag',
                'description' => '50kg layer mash',
                'qty' => 30,
                'reorder_level' => 8,
            ],
            [
                'barcode' => '4800001000189',
                'name' => 'Rice Bran 50kg',
                'category' => 'Animal Feeds',
                'cost_price' => 520.00,
                'markup_percentage' => 20.00,
                'selling_price' => 624.00,
                'unit_of_measure' => 'bag',
                'description' => '50kg rice bran feed',
                'qty' => 40,
                'reorder_level' => 10,
            ],

            // Tools & Supplies
            [
                'barcode' => '4800001000196',
                'name' => 'Knapsack Sprayer 16L',
                'category' => 'Tools',
                'cost_price' => 850.00,
                'markup_percentage' => 25.00,
                'selling_price' => 1062.50,
                'unit_of_measure' => 'pc',
                'description' => '16-liter manual knapsack sprayer',
                'qty' => 15,
                'reorder_level' => 4,
            ],
            [
                'barcode' => '4800001000202',
                'name' => 'Bolo Knife (Standard)',
                'category' => 'Tools',
                'cost_price' => 220.00,
                'markup_percentage' => 40.00,
                'selling_price' => 308.00,
                'unit_of_measure' => 'pc',
                'description' => 'Farm bolo with wooden handle',
                'qty' => 25,
                'reorder_level' => 6,
            ],
            [
                'barcode' => '4800001000219',
                'name' => 'Garden Hoe (Asyada)',
                'category' => 'Tools',
                'cost_price' => 180.00,
                'markup_percentage' => 40.00,
                'selling_price' => 252.00,
                'unit_of_measure' => 'pc',
                'description' => 'Steel garden hoe',
                'qty' => 20,
                'reorder_level' => 5,
            ],
            [
                'barcode' => '4800001000226',
                'name' => 'Plastic Seedling Tray 104 holes',
                'category' => 'Supplies',
                'cost_price' => 35.00,
                'markup_percentage' => 70.00,
                'selling_price' => 59.50,
                'unit_of_measure' => 'pc',
                'description' => '104-hole seedling tray',
                'qty' => 120,
                'reorder_level' => 30,
            ],
            [
                'barcode' => '4800001000233',
                'name' => 'Twine Rope 1kg',
                'category' => 'Supplies',
                'cost_price' => 55.00,
                'markup_percentage' => 45.00,
                'selling_price' => 79.75,
                'unit_of_measure' => 'roll',
                'description' => '1kg agricultural twine',
                'qty' => 70,
                'reorder_level' => 15,
            ],
            [
                'barcode' => '4800001000240',
                'name' => 'Empty Fertilizer Sack (Reusable)',
                'category' => 'Supplies',
                'cost_price' => 8.00,
                'markup_percentage' => 100.00,
                'selling_price' => 16.00,
                'unit_of_measure' => 'pc',
                'description' => 'Reusable woven sack',
                'qty' => 200,
                'reorder_level' => 50,
            ],

            // Low / out-of-stock samples for demo alerts
            [
                'barcode' => '4800001000257',
                'name' => 'Drip Irrigation Kit (Starter)',
                'category' => 'Tools',
                'cost_price' => 1200.00,
                'markup_percentage' => 30.00,
                'selling_price' => 1560.00,
                'unit_of_measure' => 'set',
                'description' => 'Starter drip kit for backyard garden',
                'qty' => 3,
                'reorder_level' => 5,
            ],
            [
                'barcode' => '4800001000264',
                'name' => 'Soil Conditioner 1kg',
                'category' => 'Fertilizer',
                'cost_price' => 75.00,
                'markup_percentage' => 40.00,
                'selling_price' => 105.00,
                'unit_of_measure' => 'pack',
                'description' => '1kg soil conditioner pack',
                'qty' => 0,
                'reorder_level' => 10,
            ],
        ];

        $dateReceived = now()->toDateString();
        $expiryDate = now()->addYear()->toDateString();

        foreach ($products as $index => $item) {
            $product = Product::updateOrCreate(
                ['barcode' => $item['barcode']],
                [
                    'name' => $item['name'],
                    'category' => $item['category'],
                    'cost_price' => $item['cost_price'],
                    'markup_percentage' => $item['markup_percentage'],
                    'selling_price' => $item['selling_price'],
                    'unit_of_measure' => $item['unit_of_measure'],
                    'description' => $item['description'],
                    'image_url' => null,
                ]
            );

            $productId = $product->product_id ?? $product->id;
            $reorderLevel = (int) ($item['reorder_level'] ?? 10);

            foreach ($branches as $bIndex => $branch) {
                $branchId = $branch->branch_id ?? $branch->id;
                $batchName = 'DEMO-B'.($index + 1).'-'.($bIndex + 1);

                // Slight stock variance per branch for a more realistic demo
                $qty = (int) $item['qty'];
                if ($bIndex > 0 && $qty > 0) {
                    $qty = max(0, $qty - (($index % 4) * 2));
                }

                DB::table('products_batches')->updateOrInsert(
                    [
                        'product_id' => $productId,
                        'branch_id' => $branchId,
                        'batch_name' => $batchName,
                    ],
                    [
                        'supplier_name' => 'Demo Supplier',
                        'quantity_received' => max($qty, 1),
                        'quantity_remaining' => $qty,
                        'unit_cost' => $item['cost_price'],
                        'date_received' => $dateReceived,
                        'expiry_date' => $expiryDate,
                    ]
                );

                Inventory::updateOrCreate(
                    [
                        'product_id' => $productId,
                        'branch_id' => $branchId,
                    ],
                    [
                        'quantity' => $qty,
                        'reorder_level' => $reorderLevel,
                    ]
                );
            }
        }
    }
}
