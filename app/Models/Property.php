<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    protected $fillable = [
        'seller_id', 'title', 'description', 'price', 'location',
        'property_type', 'bedrooms', 'bathrooms', 'lot_size', 'status', 'image_url'
    ];

    public function seller() { return $this->belongsTo(User::class, 'seller_id'); }
    public function reservations() { return $this->hasMany(PropertyReservation::class); }
    public function inquiries() { return $this->hasMany(PropertyInquiry::class); }
}
