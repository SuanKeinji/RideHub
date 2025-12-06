<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Van extends Model
{
    use HasFactory;

    protected $table = 'vans';

    protected $fillable = [
        'user_id',
        'owner',
        'make',
        'model',
        'class',
        'year',
        'color',
        'seats',
        'fuel_used',
        'contact_number',
        'address',
        'transmission',
        'price',
        'image_path',
        'availability_status',
        'vehicle_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
