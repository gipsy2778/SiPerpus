<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bookshelf extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'bookshelfs';

    // Kolom yang boleh diisi [cite: 63, 69]
    protected $fillable = ['code', 'name'];

    // Relasi: Satu rak bisa memiliki banyak buku
    public function books()
    {
        return $this->hasMany(Book::class, 'bookshelf_id');
    }
}