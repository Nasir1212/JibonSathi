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
        Schema::create('my_purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
            $table->string('package_id')->nullable(); 
            $table->string('payment_id')->nullable()->unique();     
            $table->double('paying_amount', 10, 2);    
            $table->string('currency')->default('usd');
            $table->string('blnc_transection')->nullable(); 
            $table->timestamp('payment_date')->nullable();
            $table->string('status')->default('succeeded'); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('my_purchases');
    }
};
