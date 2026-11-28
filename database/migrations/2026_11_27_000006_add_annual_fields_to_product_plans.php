<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_plans', function (Blueprint $table) {
            $table->unsignedInteger('annual_price')->nullable()->after('price_setup_label');
            $table->string('annual_note', 100)->nullable()->after('annual_price');
            $table->string('annual_commitment_note', 200)->nullable()->after('annual_note');
        });
    }

    public function down(): void
    {
        Schema::table('product_plans', function (Blueprint $table) {
            $table->dropColumn(['annual_price', 'annual_note', 'annual_commitment_note']);
        });
    }
};
