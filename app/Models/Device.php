<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Device extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_name',
        'current_flowrate',
        'current_driprate',
        'current_fluidlevel',
        'current_tubeblockage',
        'input_flowrate',
        'input_driprate',
        'input_tubeblockage',
        'status',
    ];

    // If you're doing relationships later
    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }
}
