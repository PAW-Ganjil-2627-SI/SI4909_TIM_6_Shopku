<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alamat', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('label', 50);
            $table->string('penerima', 100);
            $table->text('alamat_lengkap');
            $table->string('kota', 100);
            $table->string('kodepos', 20);
            $table->boolean('is_utama')->default(false);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alamat');
    }
};