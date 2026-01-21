<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $table = 'campaigns';
    protected $primaryKey = 'id_campaign';
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'judul',
        'deskripsi',
        'target_donasi',
        'terkumpul',
        'tanggal_kejadian',
        'lokasi',
        'risk_level',
        'risk_score',
        'risk_reasons',
        'thumbnail',
        'status',
        'created_at',
        'updated_at',
    ];
}
