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
      
        if (!Schema::hasColumn('users', 'familystatus')) {
            $table->string('familystatus')->nullable()->after('motherstatus');
        }
        if (!Schema::hasColumn('users', 'familytype')) {
            $table->string('familytype')->nullable()->after('familystatus');
        }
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
