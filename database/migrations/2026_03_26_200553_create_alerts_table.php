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
    Schema::create('alerts', function (Blueprint $table) {
        $table->id();
        $table->string('bin_id');
        $table->foreign('bin_id')->references('id')->on('bins');
        $table->string('type');                // 'bin_full', 'offline', 'low_battery'
        $table->string('message');
        $table->boolean('resolved')->default(false);
        $table->string('resolved_by')->nullable();
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alerts');
    }
};
