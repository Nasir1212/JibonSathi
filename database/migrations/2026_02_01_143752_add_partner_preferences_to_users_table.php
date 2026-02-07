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
    Schema::table('users', function (Blueprint $table) {
        $table->string('pregender')->nullable();
        $table->string('premaritalstatus')->nullable();
        $table->string('prereligion')->nullable();
        $table->string('preage')->nullable();
        $table->string('preeducation')->nullable();
        $table->string('preoccupation')->nullable();
        $table->string('preheight')->nullable();
        $table->string('preweight')->nullable();
        $table->string('presmoke')->nullable();
        $table->string('prebodytype')->nullable();
        $table->string('precomplexion')->nullable();
        $table->string('prediet')->nullable();
        $table->text('aboutpartner')->nullable();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
