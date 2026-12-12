<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $t) {
                $t->id();
                $t->string('name');
                $t->string('email')->unique();
                $t->timestamp('email_verified_at')->nullable();
                $t->string('password');
                $t->rememberToken();
                $t->timestamps();
            });
        }

        Schema::table('users', function (Blueprint $t) {
            if (!Schema::hasColumn('users', 'username')) {
                $t->string('username', 50)->nullable()->unique()->after('name');
            }
            if (!Schema::hasColumn('users', 'role')) {
                $t->string('role', 30)->default('Owner / Admin');
            }
        });

        Schema::create('kategori', function (Blueprint $t) {
            $t->id();
            $t->string('nama', 60)->unique();
        });

        Schema::create('produk', function (Blueprint $t) {
            $t->id();
            $t->string('kode_sku', 40)->unique();
            $t->string('nama', 120)->index();
            $t->foreignId('kategori_id')->constrained('kategori');
            $t->unsignedInteger('harga')->default(0);
            $t->unsignedInteger('stok')->default(0);
            $t->text('deskripsi')->nullable();
            $t->string('foto')->nullable();
            $t->timestamps();
        });

        Schema::create('transaksi', function (Blueprint $t) {
            $t->id();
            $t->string('kode', 30)->default('');
            $t->dateTime('tanggal')->index();
            $t->string('pelanggan', 100)->default('Umum');
            $t->unsignedInteger('total')->default(0);
            $t->string('status', 10)->default('Lunas');
            $t->unsignedBigInteger('user_id')->nullable();
        });

        Schema::create('transaksi_item', function (Blueprint $t) {
            $t->id();
            $t->foreignId('transaksi_id')->constrained('transaksi')->cascadeOnDelete();
            $t->foreignId('produk_id')->nullable()->constrained('produk')->nullOnDelete();
            $t->string('nama_produk', 120);
            $t->unsignedInteger('qty');
            $t->unsignedInteger('harga');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_item');
        Schema::dropIfExists('transaksi');
        Schema::dropIfExists('produk');
        Schema::dropIfExists('kategori');
        Schema::dropIfExists('users');
    }
};