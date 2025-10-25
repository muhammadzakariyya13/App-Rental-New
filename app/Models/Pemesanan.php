<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    use HasFactory;

    protected $table = 'pemesanan';
    protected $primaryKey = 'id_pemesanan';
    protected $fillable = [
        'id_akun',
        'id_properti',
        'tanggal_pemesanan',
        'status_pembayaran',
        'metode_pembayaran',
        'status_pemesanan',
        'lama_sewa',
    ];

    protected $casts = [
        'tanggal_pemesanan' => 'datetime',
    ];

    public function akun()
    {
        return $this->belongsTo(Akun::class, 'id_akun', 'id_akun');
    }

    public function properti()
    {
        return $this->belongsTo(Properti::class, 'id_properti', 'id_properti');
    }

    public function kontrak()
    {
        return $this->hasOne(Kontrak::class, 'id_pemesanan', 'id_pemesanan');
    }
}
