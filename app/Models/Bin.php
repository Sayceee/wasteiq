<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bin extends Model
{
    public $incrementing = false;   // because id is a string
    protected $keyType = 'string';

    protected $fillable = [
        'id', 'name', 'area', 'latitude', 'longitude',
        'device_id', 'fill_percent', 'status', 'battery',
        'is_online', 'last_updated',
    ];

    public function readings()
    {
        return $this->hasMany(Reading::class, 'bin_id');
    }

    public function alerts()
    {
        return $this->hasMany(Alert::class, 'bin_id');
    }

    public static function computeStatus($fill)
    {
        if ($fill >= 80) return 'full';
        if ($fill >= 30) return 'half';
        return 'empty';
    }
}