<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Properti extends Model
{
    use HasFactory;

    protected $table = 'properti';
    protected $primaryKey = 'id_properti';
    protected $fillable = ['nama', 'harga', 'foto', 'deskripsi', 'status'];

    public function pemesanan()
    {
        return $this->hasMany(Pemesanan::class, 'id_properti', 'id_properti');
    }

    public function review()
    {
        return $this->hasMany(Review::class, 'id_properti', 'id_properti');
    }

    public function kontrak()
    {
        return $this->hasMany(Kontrak::class, 'id_properti', 'id_properti');
    }
}
