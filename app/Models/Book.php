<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'author', 'year', 'category_id'];

    /**
     * 🔥 RELASI MANY TO ONE (balikan dari One to Many)
     * Buku hanya dimiliki oleh satu kategori
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * 🔥 ACCESSOR: Format tahun
     */
    public function getFormattedYearAttribute()
    {
        return $this->year ?? 'Tahun tidak diketahui';
    }
}
