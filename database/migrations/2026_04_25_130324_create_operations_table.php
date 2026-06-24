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
      Schema::create('operations', function (Blueprint $table) {
    $table->id();
    $table->string('field_id');
    $table->date('date_start');
    $table->date('date_end')->nullable();
    $table->float('duration')->nullable();
    $table->string('op_type');
    $table->string('machinery');
    $table->float('fuel_rate')->nullable();
    $table->string('worker');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('operations');
    }
};
