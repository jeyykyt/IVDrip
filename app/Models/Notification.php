<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'status',
        'message',
    ];

    public function device()
    {
        return $this->belongsTo(Device::class);
    }
}
