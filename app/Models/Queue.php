<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Queue extends Model
{
    use HasFactory;
    protected $table = 'queue';
    protected $fillable = ['order_id', 'level', 'priority'];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id', 'id');
    }
}
