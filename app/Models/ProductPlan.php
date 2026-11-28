<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductPlan extends Model
{
    protected $fillable = [
        'product',
        'name',
        'slug',
        'price_monthly_label',
        'price_setup_label',
        'annual_price',
        'annual_note',
        'annual_commitment_note',
        'setup_label',
        'setup_description',
        'contract_months',
        'cta_label',
        'contact_message',
        'is_featured',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_active'   => 'boolean',
    ];
}
