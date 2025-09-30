<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Multi_level_feedback_queueing extends Model
{
    use HasFactory;

    protected $table = 'multi_level_feedback_queueing';
    protected $primaryKey = 'id';
    protected $fillable = ['id_user', 'id_antrian', 'prioritas'];
}
