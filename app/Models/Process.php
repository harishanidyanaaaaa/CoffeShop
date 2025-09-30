<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Process extends Model
{
    use HasFactory;
    protected $table = 'process';
    protected $fillable = ['order_id', 'status', 'execution_time'];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id', 'id');
    }
}
