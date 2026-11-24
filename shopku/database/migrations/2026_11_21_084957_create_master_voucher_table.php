<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('master_voucher', function (Blueprint $table) {
            $table->increments('id_voucher');
            $table->string('nama_voucher', 100);
            $table->unsignedBigInteger('potongan_harga')->default(0);
            $table->unsignedBigInteger('minimal_belanja')->default(0);
            $table->enum('status_voucher', ['Tersedia', 'Sudah Klaim'])->default('Tersedia');
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_voucher');
    }
};