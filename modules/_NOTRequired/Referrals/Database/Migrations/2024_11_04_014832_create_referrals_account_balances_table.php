<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateReferralsAccountBalancesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('referrals_account_balances', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('client_id')->references('id')->on('users');
            $table->foreignId('referral_id')->nullable()->references('id')->on('users');
            $table->foreignId('referrals_withdraws_id')->nullable()->references('id')->on('referrals_withdraws');
            $table->foreignId('subscriptions_info_id')->nullable()->references('id')->on('subscriptions_info');
            $table->text('transaction_detail')->nullable();
            $table->decimal('amount', 22, 4);
            $table->enum('type', ['Entry', 'Payment']);
            $table->enum('status', ['Pending', 'Complete'])->default('Pending');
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
        Schema::dropIfExists('referrals_account_balances');
    }
}
