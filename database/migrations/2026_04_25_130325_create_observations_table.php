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
     Schema::create('observations', function (Blueprint $table) {
    $table->id();
    $table->integer('field_id');
    $table->string('crop');
    $table->date('date');
    $table->string('growth_stage')->nullable();
    $table->string('weeds')->nullable();
    $table->string('pests')->nullable();
    $table->string('diseases')->nullable();
    $table->text('notes')->nullable();
    $table->string('photo')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('observations');
    }
};
