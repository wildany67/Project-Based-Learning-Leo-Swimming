<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->string('payment_status', 20)->default('pending')->index();
            $table->string('midtrans_order_id', 80)->nullable()->unique();
            $table->string('midtrans_transaction_id', 100)->nullable();
            $table->text('snap_token')->nullable();
            $table->unsignedBigInteger('payment_amount')->nullable();
            $table->string('payment_type', 40)->nullable();
            $table->timestamp('paid_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropUnique(['midtrans_order_id']);
            $table->dropIndex(['payment_status']);
            $table->dropColumn([
                'payment_status', 'midtrans_order_id', 'midtrans_transaction_id',
                'snap_token', 'payment_amount', 'payment_type', 'paid_at',
            ]);
        });
    }
};
