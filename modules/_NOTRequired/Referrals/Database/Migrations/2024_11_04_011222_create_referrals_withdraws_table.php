<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateReferralsWithdrawsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('referrals_withdraws', function (Blueprint $table) {
            $table->id();
            $table->foreignId('approved_by')->nullable()->references('id')->on('users');
            $table->foreignId('client_id')->references('id')->on('users');
            $table->foreignId('status_id')->references('id')->on('referrals_withdraws_status');
            $table->foreignId('accounts_data_id')->references('id')->on('referral_accounts_data');
            $table->decimal('withdraw_amount', 22, 4);
            $table->decimal('withdrawal_commission', 22, 4);
            $table->decimal('withdraw_amount_total', 22, 4);
            $table->string('voucher_of_payment')->nullable();
            $table->timestamp('date_account_paid')->nullable();
            $table->timestamps();
        });
    } 

    /** approved by
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('referrals_withdraws');
    }
}
