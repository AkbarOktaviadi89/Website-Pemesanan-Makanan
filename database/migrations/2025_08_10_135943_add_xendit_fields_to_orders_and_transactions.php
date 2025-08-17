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
        Schema::table('orders', function (Blueprint $t) {
            $t->string('xendit_invoice_id')->nullable()->index();
            $t->string('xendit_invoice_url')->nullable();
            $t->string('payment_status')->default('PENDING'); // mirror status Xendit: PENDING/PAID/EXPIRED
            $t->timestamp('paid_at')->nullable();
        });

        Schema::table('transactions', function (Blueprint $t) {
            $t->string('xendit_invoice_id')->nullable()->index();
            $t->string('xendit_invoice_url')->nullable();
            $t->string('payment_status')->default('PENDING');
            $t->timestamp('paid_at')->nullable();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders_and_transactions', function (Blueprint $table) {
            //
        });
    }
};
