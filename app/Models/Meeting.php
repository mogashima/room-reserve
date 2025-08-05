<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Meeting extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'start_time',
        'end_time',
        'room_id',
    ];

    // 会議室（Room）とのリレーション
    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}