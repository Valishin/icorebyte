<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_plans', function (Blueprint $table) {
            $table->string('setup_label')->nullable()->after('price_setup_label');
            $table->text('setup_description')->nullable()->after('setup_label');
        });
    }

    public function down(): void
    {
        Schema::table('product_plans', function (Blueprint $table) {
            $table->dropColumn(['setup_label', 'setup_description']);
        });
    }
};
