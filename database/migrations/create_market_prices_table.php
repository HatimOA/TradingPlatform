<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('market_prices', function (Blueprint $table) {
            $table->id();

            $table->foreignId('asset_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->decimal('price', 15, 4);
            $table->decimal('variation', 15, 4)->default(0);
            $table->decimal('variation_percent', 10, 4)->default(0);
            $table->unsignedBigInteger('volume')->default(0);
            $table->timestamp('captured_at');

            $table->timestamps();

            $table->index(['asset_id', 'captured_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('market_prices');
    }
};
