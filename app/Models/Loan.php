<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_npm',
        'loan_at',
        'return_at',
    ];

    // Relasi: Peminjaman ini dilakukan oleh satu User
    public function user()
    {
        // Kita spesifikasikan 'user_npm' sebagai FK dan 'npm' sebagai Owner Key
        return $this->belongsTo(User::class, 'user_npm', 'npm');
    }

    // Relasi: Satu peminjaman bisa memiliki banyak detail buku
    public function loan_details()
    {
        return $this->hasMany(LoanDetail::class, 'loan_id');
    }
}