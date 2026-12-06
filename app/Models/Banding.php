<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banding extends Model
{
    protected $table = 'banding';
    protected $primaryKey = 'id_banding';

    protected $fillable = [
        'alasan',
        'status',
        'catatan_admin',
        'waktu_keputusan',
        'id_prospek',
        'id_user',
    ];

    protected function casts(): array
    {
        return ['waktu_keputusan' => 'datetime'];
    }

    public function prospek()
    {
        return $this->belongsTo(Prospect::class, 'id_prospek', 'id_prospek');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
