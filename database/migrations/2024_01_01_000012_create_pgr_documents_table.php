<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pgr_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('provider_id')->constrained('providers');
            $table->foreignId('company_id')->constrained('companies');
            $table->foreignId('risk_inventory_id')->constrained('risk_inventories');
            $table->unsignedInteger('version');
            $table->string('status')->default('generated');
            $table->string('file_path');
            $table->foreignId('generated_by')->nullable()->constrained('users');
            $table->timestamp('generated_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['company_id', 'version']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pgr_documents');
    }
};
