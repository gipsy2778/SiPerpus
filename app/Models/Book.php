<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'year',
        'publisher',
        'city',
        'cover',
        'bookshelf_id',
        'category_id', // Pastikan ini ada sesuai perbaikan migrasi tadi
    ];

    // Relasi: Buku ini dimiliki oleh satu Rak
    public function bookshelf()
    {
        return $this->belongsTo(Bookshelf::class, 'bookshelf_id');
    }

    // Relasi: Buku ini dimiliki oleh satu Kategori
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}