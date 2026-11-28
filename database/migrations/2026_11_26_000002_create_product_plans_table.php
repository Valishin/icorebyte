<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_plans', function (Blueprint $table) {
            $table->id();
            $table->string('product')->index();         // slug del producto, e.g. 'tpv-hosteleria'
            $table->string('name');
            $table->string('slug');
            $table->string('price_monthly_label');
            $table->string('price_setup_label')->nullable();
            $table->unsignedSmallInteger('contract_months')->default(0);
            $table->string('cta_label')->default('Me interesa');
            $table->text('contact_message')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['product', 'slug']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_plans');
    }
};
