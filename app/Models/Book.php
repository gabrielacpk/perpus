<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = ['title', 'author', 'stock'];

    // satu buku punya banyak peminjaman
    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
}
