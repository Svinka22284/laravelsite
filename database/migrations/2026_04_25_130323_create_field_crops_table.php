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
     Schema::create('field_crops', function (Blueprint $table) {
    $table->id();
    $table->string('crop_name');
    $table->float('area');
    $table->float('yield_dt');
    $table->float('price_dt');
    $table->string('byproduct')->nullable();
    $table->float('byproduct_qty')->nullable();
    $table->float('byproduct_price')->nullable();
    $table->float('cert_seed_pct')->nullable();
    $table->string('zzr_intensity')->nullable();
    $table->float('total')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('field_crops');
    }
};
