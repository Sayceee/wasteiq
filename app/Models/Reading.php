<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reading extends Model
{
    protected $fillable = ['bin_id', 'fill_percent', 'battery', 'status'];

    public function bin()
    {
        return $this->belongsTo(Bin::class, 'bin_id');
    }
}