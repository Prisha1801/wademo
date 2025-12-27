<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateReferralAccountsDataTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('referral_accounts_data', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_type_id')->references('id')->on('referral_account_types');
            $table->foreignId('client_id')->references('id')->on('users');
            $table->string('name', 255)->nullable();
            $table->string('email', 255)->nullable();
            $table->string('dni', 255)->nullable();
            $table->string('bank_name', 255)->nullable();
            $table->string('bank_number', 255)->nullable();
            $table->string('routing_number', 255)->nullable();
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
        Schema::dropIfExists('referral_accounts_data');
    }
}
