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
        Schema::create('customer_tths', function (Blueprint $table) {
            $table->id();
            $table->string('tth_no', 30);
            $table->string('sales_id', 50);
            $table->string('ttottp_no', 30);
            $table->string('cust_id', 50);
            $table->dateTime('doc_date')->nullable();
            $table->boolean('received')->default(false);
            $table->dateTime('received_date')->nullable();
            $table->string('failed_reason', 100)->nullable();
            $table->timestamps();

            $table->index('tth_no');
            $table->index('ttottp_no');
            $table->foreign('cust_id')->references('cust_id')->on('customers')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_tths');
    }
};
