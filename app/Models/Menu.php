<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $table = 'menu';
        protected $primaryKey = 'id';
    protected $fillable = ['nama_menu',
    'id_kategori',
    'harga',    
    'deskripsi',
    'waktu_proses',
    'gambar'
    
];
    
        public function kategori()
        {
            return $this->belongsTo(Kategori::class, 'id_kategori', 'id');
        }

        public function order()
        {
            return $this->hasMany(Order::class, 'id_menu', 'id');
        }

        public function transaksi()
        {
            return $this->hasMany(Transaksi::class, 'id_menu', 'id');
        }   

        public function antrian()
        {
            return $this->hasMany(Antrian::class, 'id_menu', 'id');
        }

        
}
