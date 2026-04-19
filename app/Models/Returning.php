<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Returning extends Model
{
    use HasFactory;

    // Menegaskan nama tabel sesuai ERD 
    protected $table = 'returns';

    protected $fillable = [
        'loan_detail_id',
        'charge',
        'amount',
    ];

    // Relasi: Data pengembalian ini merujuk ke satu Detail Peminjaman [cite: 38]
    public function loan_detail()
    {
        return $this->belongsTo(LoanDetail::class, 'loan_detail_id');
    }
}