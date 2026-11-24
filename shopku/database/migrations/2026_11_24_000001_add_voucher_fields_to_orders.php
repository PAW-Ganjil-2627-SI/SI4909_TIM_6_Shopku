<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedInteger('id_voucher')->nullable();
            $table->unsignedBigInteger('diskon_voucher')->default(0);

            $table->foreign('id_voucher')
                ->references('id_voucher')
                ->on('master_voucher')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['id_voucher']);
            $table->dropColumn(['id_voucher', 'diskon_voucher']);
        });
    }
};