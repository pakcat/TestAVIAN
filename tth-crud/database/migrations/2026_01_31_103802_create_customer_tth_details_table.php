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
        Schema::create('customer_tth_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_tth_id')->constrained('customer_tths')->cascadeOnDelete();
            $table->string('tth_no', 30);
            $table->string('ttottp_no', 30);
            $table->string('jenis', 50);
            $table->unsignedInteger('qty');
            $table->string('unit', 10);
            $table->timestamps();

            $table->index('tth_no');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_tth_details');
    }
};
