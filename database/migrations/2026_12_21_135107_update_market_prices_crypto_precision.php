<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('market_prices', function (Blueprint $table) {
            $table->decimal('price', 24, 8)->change();
            $table->decimal('variation', 24, 8)->default(0)->change();
            $table->decimal('variation_percent', 12, 6)->default(0)->change();
            $table->decimal('volume', 24, 8)->default(0)->change();
        });
    }

    public function down(): void
    {
        Schema::table('market_prices', function (Blueprint $table) {
            $table->decimal('price', 15, 4)->change();
            $table->decimal('variation', 15, 4)->default(0)->change();
            $table->decimal('variation_percent', 10, 4)->default(0)->change();
            $table->unsignedBigInteger('volume')->default(0)->change();
        });
    }
};

