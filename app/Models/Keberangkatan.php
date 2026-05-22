<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Keberangkatan extends Model
{
    use HasFactory;

    protected $fillable = [
        'kapal_id',
        'pelabuhan_id',
        'tujuan',
        'waktu_berangkat',
        'waktu_tiba',
    ];

    protected $casts = [
        'waktu_berangkat' => 'datetime',
        'waktu_tiba' => 'datetime',
    ];

    public function kapal()
    {
        return $this->belongsTo(Kapal::class);
    }

    public function pelabuhan()
    {
        return $this->belongsTo(Pelabuhan::class);
    }
}
