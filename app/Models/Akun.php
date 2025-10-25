<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Akun extends Model
{
    use HasFactory;

    protected $table = 'akun';
    protected $primaryKey = 'id_akun';
    protected $fillable = ['user_id','username','password','email','phone'];
    protected $hidden = ['password'];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id', 'id');
    }

    public function pemesanan()
    {
        return $this->hasMany(Pemesanan::class, 'id_akun', 'id_akun');
    }

    public function review()
    {
        return $this->hasMany(Review::class, 'id_akun', 'id_akun');
    }
}
