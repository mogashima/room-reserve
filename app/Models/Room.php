<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    // 複数代入を許可するカラム
    protected $fillable = [
        'name',
        'capacity',
        'location',
    ];

    // Room は複数の予約を持つ（1対多）
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}