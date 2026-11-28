<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('tpv_plans');
    }

    public function down(): void
    {
        // Recreación no necesaria; restaurar desde la migración original si hace falta
    }
};
