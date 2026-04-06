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
    Schema::create('readings', function (Blueprint $table) {
        $table->id();
        $table->string('bin_id');
        $table->foreign('bin_id')->references('id')->on('bins');
        $table->integer('fill_percent');
        $table->integer('battery')->nullable();
        $table->enum('status', ['empty', 'half', 'full']);
        $table->timestamps();   // created_at = reading time
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('readings');
    }
};
