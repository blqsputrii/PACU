<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KlaimReward extends Model
{
    protected $table = 'klaim_reward';
    protected $primaryKey = 'id_klaim';

    protected $fillable = [
        'jumlah_poin',
        'keterangan',
        'status',
        'catatan_admin',
        'waktu_keputusan',
        'id_user',
        'id_admin',
        'id_poin',
    ];

    protected function casts(): array
    {
        return ['waktu_keputusan' => 'datetime'];
    }

    public function pegawai()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'id_admin', 'id_user');
    }

    public function poin()
    {
        return $this->belongsTo(PointsLedger::class, 'id_poin', 'id_poin');
    }
}
