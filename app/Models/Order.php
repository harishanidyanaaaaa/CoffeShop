<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $table = 'order';
    protected $primaryKey = 'id';
    protected $fillable = ['id_menu', 'id_user', 'jumlah', 'total_harga', 'total_bayar', 'status', 'level_antrian', 'updated_at'];

    public function menu()
    {
        return $this->belongsTo(Menu::class, 'id_menu');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function kategori()
    {
        return $this->hasMany(Kategori::class, 'id_kategori', 'id');
    }

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'id_order', 'id');
    }

    public function antrian()
    {
        return $this->hasMany(Antrian::class, 'id_order', 'id');
    }

    public function process()
    {
        return $this->hasMany(Process::class, 'order_id', 'id');
    }

    public function queue()
    {
        return $this->hasMany(Queue::class, 'order_id', 'id');
    }

}
