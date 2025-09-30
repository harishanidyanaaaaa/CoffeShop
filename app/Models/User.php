<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
    use HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function order()
    {
        return $this->hasMany(Order::class, 'id_user', 'id');
    }

    public function antrian()
    {
        return $this->hasMany(Antrian::class, 'id_user', 'id');
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id', 'id');
    }


    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'id_user', 'id');
    }

    public function kategori()
    {
        return $this->hasMany(Kategori::class, 'id_user', 'id');
    }

    public function menu()
    {
        return $this->hasMany(Menu::class, 'id_user', 'id');
    }

    public function process()
    {
        return $this->hasMany(Process::class, 'id_user', 'id');
    }

    public function queue()
    {
        return $this->hasMany(Queue::class, 'id_user', 'id');
    }
}
