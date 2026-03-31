<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
    'user_id',
    'book_id',
    'nama',
    'email',
    'no_tlp',
    'tanggal_pinjam',
    'jatuh_tempo',
    'tanggal_kembali',
    'status'
];

    public function book()
{
    return $this->belongsTo(Book::class);
}


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function return()
{
    return $this->hasOne(ReturnModel::class);
}
}
