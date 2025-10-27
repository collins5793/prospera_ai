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
        Schema::create('refferals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parrain_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('filleul_id_1')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('filleul_id_1_v', 15, 2)->nullable();
            $table->foreignId('filleul_id_2')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('filleul_id_2_v', 15, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('refferals');
    }
};
