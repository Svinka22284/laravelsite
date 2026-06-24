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
     Schema::create('operation_inputs', function (Blueprint $table) {
    $table->id();
    $table->string('field_id');
    $table->date('date_start')->nullable();
    $table->date('date_end')->nullable();
    $table->float('duration')->nullable();
    $table->string('worker');
    $table->string('material')->nullable();
    $table->float('rate')->nullable();
    $table->float('price')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('operation_inputs');
    }
};
