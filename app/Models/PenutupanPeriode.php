<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenutupanPeriode extends Model
{
    public const NAMA_BULAN = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    protected $table = 'penutupan_periode';
    protected $primaryKey = 'id_penutupan';

    protected $fillable = [
        'bulan',
        'tahun',
        'total_pegawai',
        'total_poin',
        'catatan',
        'waktu_penutupan',
        'id_user',
    ];

    protected function casts(): array
    {
        return ['waktu_penutupan' => 'datetime'];
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function detail()
    {
        return $this->hasMany(MonthlyLeaderboard::class, 'id_penutupan', 'id_penutupan');
    }

    public function getNamaPeriodeAttribute(): string
    {
        return self::NAMA_BULAN[$this->bulan].' '.$this->tahun;
    }
}
