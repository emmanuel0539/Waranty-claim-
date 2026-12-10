<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Claim extends Model
{
    protected $fillable = [
        'customer_id', 'product_id', 'claim_date',
        'issue_description', 'status', 'remarks'
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function isEligible()
    {
        return $this->claim_date >= $this->product->purchase_date
            && $this->claim_date <= $this->product->warranty_expiry;
    }
}