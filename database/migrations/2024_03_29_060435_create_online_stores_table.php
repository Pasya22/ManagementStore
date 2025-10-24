<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up()
    {
        // Create roles table
        Schema::create('role', function (Blueprint $table) {
            $table->uuid('id_role')->primary();
            $table->string('role', 255);
            $table->timestamps();
        });

        // Create users table
        Schema::create('user', function (Blueprint $table) {
            $table->uuid('id_user')->primary();
            $table->uuid('id_role');
            $table->string('foto', 255)->nullable();
            $table->string('nama_lengkap', 255);
            $table->string('email', 255)->unique();
            $table->string('username', 255)->unique();
            $table->string('password', 255);
            $table->string('telephone', 255)->nullable();
            $table->timestamps();

            $table->foreign('id_role')->references('id_role')->on('role')->onDelete('cascade');
        });

        // Create data_kategori table
        Schema::create('data_kategori', function (Blueprint $table) {
            $table->uuid('id_kategori')->primary();
            $table->string('nama_kategori', 255);
            $table->timestamps();
        });

        // Create data_barang table
        Schema::create('data_barang', function (Blueprint $table) {
            $table->uuid('id_barang')->primary();
            $table->uuid('id_kategori');
            $table->string('nama_barang', 255);
            $table->decimal('harga', 12, 2);
            $table->integer('stok');
            $table->string('gambar', 255)->nullable();
            $table->timestamps();

            $table->foreign('id_kategori')->references('id_kategori')->on('data_kategori')->onDelete('cascade');
        });

        // Create diskon table
        Schema::create('diskon', function (Blueprint $table) {
            $table->uuid('id_diskon')->primary();
            $table->uuid('id_barang')->nullable();
            $table->integer('diskon')->nullable();
            $table->timestamps();

            $table->foreign('id_barang')->references('id_barang')->on('data_barang')->onDelete('cascade');
        });

        // Create data_pembayaran table
        Schema::create('data_pembayaran', function (Blueprint $table) {
            $table->uuid('id_pembayaran')->primary();
            $table->uuid('id_barang');
            $table->uuid('id_user');
            $table->integer('jumlah_barang');
            $table->decimal('total_harga', 12, 2);
            $table->uuid('id_diskon')->nullable();
            $table->timestamps();

            $table->foreign('id_barang')->references('id_barang')->on('data_barang')->onDelete('cascade');
            $table->foreign('id_user')->references('id_user')->on('user')->onDelete('cascade');
            $table->foreign('id_diskon')->references('id_diskon')->on('diskon')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('data_pembayaran');
        Schema::dropIfExists('diskon');
        Schema::dropIfExists('data_barang');
        Schema::dropIfExists('data_kategori');
        Schema::dropIfExists('user');
        Schema::dropIfExists('role');
    }
};
