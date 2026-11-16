<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_kategori';

    protected $fillable = [
        'kategori',
        'deskripsi',
        'image',
    ];

    public function products()
    {
        return $this->hasMany(Product::class, 'kategori_id', 'id_kategori');
    }

    public function borrows()
    {
        return $this->hasMany(Product::class, 'kategori_id', 'id_kategori');
    }
}
