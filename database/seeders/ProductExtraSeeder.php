<?php

namespace Database\Seeders;

use App\Models\ProductExtra;
use Illuminate\Database\Seeder;

class ProductExtraSeeder extends Seeder
{
    public function run(): void
    {
        $extras = [
            [
                'product'               => 'tpv-hosteleria',
                'name'                  => 'Impresora adicional',
                'description'           => 'Impresora térmica 80 mm adicional (ESC/POS) para barra o cocina.',
                'price_purchase_label'  => '+125 € + IVA',
                'price_monthly_label'   => null,
                'sort_order'            => 1,
                'is_active'             => true,
            ],
        ];

        foreach ($extras as $extra) {
            ProductExtra::firstOrCreate(
                ['product' => $extra['product'], 'name' => $extra['name']],
                $extra
            );
        }
    }
}
