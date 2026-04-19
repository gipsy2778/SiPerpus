<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'categories';

    // Kolom yang boleh diisi [cite: 17]
    protected $fillable = ['category'];

    // Relasi: Satu kategori bisa dimiliki oleh banyak buku
    public function books()
    {
        return $this->hasMany(Book::class, 'category_id');
    }
}