<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    protected $fillable = ['product_name', 'destination', 'courier', 'tracking_number', 'shipped_on', 'is_public'];

    protected function casts(): array
    {
        return [
            'shipped_on' => 'date',
            'is_public' => 'boolean',
        ];
    }
}
