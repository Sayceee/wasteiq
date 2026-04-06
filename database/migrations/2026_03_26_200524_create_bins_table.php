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
    Schema::create('bins', function (Blueprint $table) {
        $table->string('id')->primary();          // e.g. 'bin_001'
        $table->string('name');
        $table->string('area')->nullable();
        $table->decimal('latitude', 9, 6);
        $table->decimal('longitude', 9, 6);
        $table->string('device_id')->unique();    // ESP32 chip ID
        $table->integer('fill_percent')->default(0);
        $table->enum('status', ['empty', 'half', 'full'])->default('empty');
        $table->integer('battery')->default(100);
        $table->boolean('is_online')->default(true);
        $table->timestamp('last_updated')->nullable();
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bins');
    }
};
