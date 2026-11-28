<?php

namespace Database\Seeders;

use App\Models\ProductPlan;
use Illuminate\Database\Seeder;

class ProductPlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'product'              => 'tpv-hosteleria',
                'name'                 => 'Solo software',
                'slug'                 => 'solo-software',
                'price_monthly_label'  => '36,99 €/mes',
                'price_setup_label'    => '129 €',
                'setup_label'          => 'Pago inicial',
                'setup_description'    => 'Puesta en marcha: instalación en tu equipo, configuración de impresoras, carga de tu carta y formación.',
                'annual_price'         => 369,
                'annual_note'          => '2 meses gratis',
                'annual_commitment_note' => null,
                'contract_months'      => 0,
                'cta_label'            => 'Me interesa',
                'contact_message'      => 'Hola, me interesa el TPV Hostelería – Solo software (129 € + IVA pago inicial y 36,99 €/mes + IVA). ¿Me podéis dar más información?',
                'is_featured'          => false,
                'sort_order'           => 1,
                'is_active'            => true,
            ],
            [
                'product'              => 'tpv-hosteleria',
                'name'                 => 'Pack en propiedad',
                'slug'                 => 'pack-propiedad',
                'price_monthly_label'  => '36,99 €/mes',
                'price_setup_label'    => '749 €',
                'setup_label'          => 'Pago inicial',
                'setup_description'    => 'Equipo completo en propiedad: pantalla táctil, miniPC, impresora, cajón, teclado y ratón. Los 749 € son el equipo tuyo. Instalación, carga de carta y formación incluidas.',
                'annual_price'         => 369,
                'annual_note'          => '2 meses gratis',
                'annual_commitment_note' => null,
                'contract_months'      => 0,
                'cta_label'            => 'Me interesa',
                'contact_message'      => 'Hola, me interesa el TPV Hostelería – Pack en propiedad (749 € + IVA equipo en propiedad y 36,99 €/mes + IVA). ¿Me podéis dar más información?',
                'is_featured'          => false,
                'sort_order'           => 2,
                'is_active'            => true,
            ],
            [
                'product'              => 'tpv-hosteleria',
                'name'                 => 'Pack en alquiler',
                'slug'                 => 'pack-alquiler',
                'price_monthly_label'  => '74,99 €/mes',
                'price_setup_label'    => null,
                'setup_label'          => 'Pago inicial',
                'setup_description'    => 'Equipo, instalación, carga de carta y formación incluidos en la cuota.',
                'annual_price'         => 825,
                'annual_note'          => '1 mes gratis',
                'annual_commitment_note' => 'Permanencia 24 meses (2 pagos anuales)',
                'contract_months'      => 12,
                'cta_label'            => 'Me interesa',
                'contact_message'      => 'Hola, me interesa el TPV Hostelería – Pack en alquiler (74,99 €/mes + IVA, sin pago inicial, permanencia 12 meses, 2 impresoras incluidas). ¿Me podéis dar más información?',
                'is_featured'          => true,
                'sort_order'           => 3,
                'is_active'            => true,
            ],
        ];

        foreach ($plans as $plan) {
            ProductPlan::firstOrCreate(
                ['product' => $plan['product'], 'slug' => $plan['slug']],
                $plan
            );
        }
    }
}
