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
         Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('phone_number');
            $table->string('father_name');
            $table->string('email');
            $table->string('address');
            $table->string('city');
            $table->date('submission_date');
            $table->string('total_fee');
            $table->string('payment_method');
            $table->string('jazzcash_number')->nullable();
            $table->string('jazzcash_transaction_id')->nullable();
            $table->string('easypaisa_number')->nullable();
            $table->string('easypaisa_transaction_id')->nullable();
            $table->string('bank_account_number')->nullable();
            $table->string('bank_transaction_id')->nullable();
            $table->string('cash_receipt_number')->nullable();
            $table->boolean('declaration');
            $table->string('cash_receipt_screenshot')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
