<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description'];

    /**
     * 🔥 RELASI ONE TO MANY
     * Satu kategori memiliki banyak buku
     */
    public function books()
    {
        return $this->hasMany(Book::class);
    }

    /**
     * 🔥 ACCESSOR: Menampilkan jumlah buku
     */
    public function getTotalBooksAttribute()
    {
        return $this->books()->count();
    }
}
