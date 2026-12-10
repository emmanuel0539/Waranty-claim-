<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name', 'serial_number',
        'purchase_date', 'warranty_expiry'
    ];

    public function claims()
    {
        return $this->hasMany(Claim::class);
    }

    public function isWarrantyActive()
    {
        return $this->purchase_date <= today()->toDateString()
            && $this->warranty_expiry >= today()->toDateString();
    }
}