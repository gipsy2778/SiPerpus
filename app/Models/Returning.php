<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Returning extends Model
{
    protected $table = 'returns';
    protected $fillable = ['loan_detail_id', 'charge', 'amount'];

    public function loanDetail()
    {
        return $this->belongsTo(LoanDetail::class);
    }
}
