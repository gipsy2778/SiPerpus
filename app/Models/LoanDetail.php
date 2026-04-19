<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanDetail extends Model
{
    use HasFactory;

    // Menegaskan nama tabel karena menggunakan snake_case 
    protected $table = 'loan_detail';

    protected $fillable = [
        'loan_id',
        'book_id',
        'is_return',
    ];

    // Relasi: Detail ini merujuk ke satu Peminjaman [cite: 73]
    public function loan()
    {
        return $this->belongsTo(Loan::class, 'loan_id');
    }

    // Relasi: Detail ini merujuk ke satu Buku [cite: 77]
    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id');
    }

    // Relasi: Satu detail peminjaman bisa memiliki satu catatan pengembalian/denda [cite: 38]
    public function returning()
    {
        return $this->hasOne(Returning::class, 'loan_detail_id');
    }
}