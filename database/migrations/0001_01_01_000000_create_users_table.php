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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('email')->unique()->nullable();
            $table->string('provider')->nullable();
            $table->string('provider_id')->nullable();
            $table->string('gender')->nullable();
            $table->string('age')->nullable();
            $table->string('height')->nullable();
            $table->string('location')->nullable();
            $table->string('religion')->nullable();
            $table->string('mothertongue')->nullable();
            $table->string('occupation')->nullable();
            $table->string('maritalstatus')->nullable();
            $table->string('avatar')->nullable();
            $table->tinyInteger('user_type')->default(0);
            $table->tinyInteger('status')->default(0);
            $table->tinyInteger('pending')->default(0);
            $table->integer('priority')->default(0);
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();

            $table->text('details')->nullable();

            $table->string('weight')->nullable();
            $table->string('bodytype')->nullable();
            $table->string('blood')->nullable();
            $table->string('smoke')->nullable();
            $table->string('complexion')->nullable();
            $table->string('dob')->nullable();
            $table->string('country')->nullable();
            $table->string('grewup')->nullable();

            $table->string('fatherstatus')->nullable();
            $table->string('motherstatus')->nullable();
            $table->string('brothers')->nullable();
            $table->string('sisters')->nullable();
            $table->string('familystatus')->nullable();
            $table->string('familytype')->nullable();

            $table->string('education')->nullable();
            $table->string('profession')->nullable();
            $table->string('university')->nullable();
            $table->string('income')->nullable();
            $table->string('workingwith')->nullable();

            $table->string('userphone')->unique()->nullable();
            $table->string('userfacebook')->nullable();

            $table->text('testimonial')->nullable();
            $table->string('payment_id')->nullable();
            $table->string('paying_amount')->nullable();
            $table->string('blnc_transection')->nullable();
            $table->string('payment_date')->nullable();
            $table->string('payment_exp')->nullable();

            $table->string('gimage1')->nullable();
            $table->string('gimage2')->nullable();
            $table->string('gimage3')->nullable();
            $table->string('gimage4')->nullable();
            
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

            $table->rememberToken()->nullable();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
