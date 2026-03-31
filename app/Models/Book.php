<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
       protected $fillable = [
        'judul',
        'penulis',
        'penerbit',
        'cover',
        'category_id',
        'tahun_terbit',
        'stok'
    ];
    
    public function category()
{
    return $this->belongsTo(Category::class);
}


    public function loans()
{
    return $this->hasMany(Loan::class);
}

public function reviews()
{
    return $this->hasMany(Review::class);
}

}
