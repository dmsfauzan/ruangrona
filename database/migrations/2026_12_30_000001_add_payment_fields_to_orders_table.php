<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('invoice_no')->nullable()->unique()->after('id');
            $table->string('payment_method', 20)->default('transfer')->after('bukti_pembayaran');
            $table->bigInteger('amount_due')->default(0)->after('payment_method');
            $table->bigInteger('amount_paid')->default(0)->after('amount_due');
            $table->timestamp('payment_due_at')->nullable()->after('amount_paid');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['invoice_no', 'payment_method', 'amount_due', 'amount_paid', 'payment_due_at']);
        });
    }
};
