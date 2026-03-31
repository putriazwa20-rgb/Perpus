<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReturnModel extends Model
{
    protected $table = 'returns';

    protected $fillable = [
        'loan_id',
        'tanggal_kembali'
    ];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }
}
