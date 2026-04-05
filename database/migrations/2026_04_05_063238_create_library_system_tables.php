<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        // Kode Schema::create Anda sudah benar...
        Schema::create('users', function (Blueprint $table) {
            $table->unsignedBigInteger('npm')->primary();
            $table->string('username');
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->timestamps();
        });

        Schema::create('bookshelfs', function (Blueprint $table) {
            $table->id();
            $table->string('code', 15);
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('category');
            $table->timestamps();
        });

        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('author');
            $table->year('year');
            $table->string('publisher');
            $table->string('city');
            $table->string('cover')->nullable();
            $table->foreignId('bookshelf_id')->constrained('bookshelfs')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_npm');
            $table->foreign('user_npm')->references('npm')->on('users')->onDelete('cascade');
            $table->date('loan_at');
            $table->date('return_at');
            $table->timestamps();
        });

        Schema::create('loan_detail', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_id')->constrained('loans')->onDelete('cascade');
            $table->foreignId('book_id')->constrained('books')->onDelete('cascade');
            $table->boolean('is_return')->default(false);
            $table->timestamps();
        });

        Schema::create('returns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_detail_id')->constrained('loan_detail')->onDelete('cascade');
            $table->boolean('charge');
            $table->integer('amount');
            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi (Hapus tabel dalam urutan yang benar).
     */
    public function down(): void
    {
        // Urutan penghapusan harus dari tabel yang memiliki Foreign Key terlebih dahulu
        Schema::dropIfExists('returns');
        Schema::dropIfExists('loan_detail');
        Schema::dropIfExists('loans');
        Schema::dropIfExists('books');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('bookshelfs');
        Schema::dropIfExists('users');
    }
};