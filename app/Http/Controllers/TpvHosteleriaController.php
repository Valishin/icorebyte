<?php

namespace App\Http\Controllers;

use App\Models\ProductExtra;
use App\Models\ProductPlan;
use Inertia\Inertia;
use Inertia\Response;

class TpvHosteleriaController extends Controller
{
    public function show(): Response
    {
        return Inertia::render('TpvHosteleria', [
            'plans'  => ProductPlan::where('product', 'tpv-hosteleria')
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(),
            'extras' => ProductExtra::where('product', 'tpv-hosteleria')
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(),
        ]);
    }
}
