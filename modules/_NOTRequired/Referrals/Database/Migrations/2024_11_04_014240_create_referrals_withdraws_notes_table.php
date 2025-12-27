<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateReferralsWithdrawsNotesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('referrals_withdraws_notes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('referrals_withdraws_id')->references('id')->on('referrals_withdraws');
            $table->foreignId('user_id')->references('id')->on('users');
            $table->text('note');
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
        Schema::dropIfExists('referrals_withdraws_notes');
    }
}
