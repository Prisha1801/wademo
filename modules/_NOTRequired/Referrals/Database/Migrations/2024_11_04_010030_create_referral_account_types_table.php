<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateReferralAccountTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('referral_account_types', function (Blueprint $table) {
            $table->id();            
            $table->string('name',250);
            $table->string('logo',250);
            $table->text('description')->nullable();
            $table->boolean('enable')->default(true);
            $table->boolean('contains_name')->default(false);
            $table->boolean('contains_email')->default(false);
            $table->boolean('contains_dni')->default(false);
            $table->boolean('contains_bank_name')->default(false);
            $table->boolean('contains_bank_number')->default(false);
            $table->boolean('contains_routing_number')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('referral_account_types');
    }
}
