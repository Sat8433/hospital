<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pharmacy extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'hospital_id',
        'medicine_name',
        'inventory_count',
        'expiry_date',
        'price'
    ];

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }
}
