<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    protected $fillable = ['bin_id', 'type', 'message', 'resolved', 'resolved_by'];

    public function bin()
    {
        return $this->belongsTo(Bin::class, 'bin_id');
    }
}