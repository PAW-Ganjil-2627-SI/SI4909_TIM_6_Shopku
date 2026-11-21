<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pelanggan', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('nama', 100);
            $table->string('email', 100);
            $table->string('nohp', 20);
            $table->string('password', 255);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelanggan');
    }
};