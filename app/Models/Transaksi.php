<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;
    protected $table = 'transaksi';
    protected $fillable = [
        'id_order',
        'tgl_transaksi',
        'bayar',
        'status',
        'bukti_transaksi',
    ];
    public function order()
    {
        return $this->belongsTo(Order::class, 'id_order', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class, 'id_menu', 'id');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id');
    }

    public function antrian()
    {
        return $this->hasMany(Antrian::class, 'id_transaksi', 'id');
    }

 
}
