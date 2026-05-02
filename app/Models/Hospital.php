<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Hospital extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'contact_number',
        'address',
        'status'
    ];

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }
}
