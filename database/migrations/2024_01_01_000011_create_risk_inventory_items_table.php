<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('risk_inventory_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('provider_id')->constrained('providers');
            $table->foreignId('risk_inventory_id')->constrained('risk_inventories');
            $table->foreignId('risk_id')->constrained('risks');
            $table->text('existing_controls')->nullable();
            $table->text('recommended_controls')->nullable();
            $table->unsignedTinyInteger('severity');
            $table->unsignedTinyInteger('probability');
            $table->unsignedTinyInteger('exposure');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('risk_inventory_items');
    }
};
