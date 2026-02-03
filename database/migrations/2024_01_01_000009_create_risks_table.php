<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('risks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('provider_id')->constrained('providers');
            $table->foreignId('job_function_id')->constrained('job_functions');
            $table->string('type');
            $table->text('description');
            $table->unsignedTinyInteger('severity');
            $table->unsignedTinyInteger('probability');
            $table->unsignedTinyInteger('exposure');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('risks');
    }
};
