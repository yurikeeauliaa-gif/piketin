<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Kategori;
use App\Models\User;

class Barang extends Model
{
    use HasFactory;

    protected $fillable = [
    'nama_barang',
    'harga',
    'stok',
    'kategori_id',
];
public function kategori()
{
    return $this->belongsTo(\App\Models\Kategori::class);
}

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}