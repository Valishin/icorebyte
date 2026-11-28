<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('site_banners', function (Blueprint $table) {
            $table->unsignedSmallInteger('delay_seconds')->default(3)->after('is_enabled');
            $table->string('show_frequency', 10)->default('once')->after('delay_seconds'); // once, session, always
            $table->string('show_pages', 10)->default('all')->after('show_frequency');     // all, home
        });
    }

    public function down(): void
    {
        Schema::table('site_banners', function (Blueprint $table) {
            $table->dropColumn(['delay_seconds', 'show_frequency', 'show_pages']);
        });
    }
};
