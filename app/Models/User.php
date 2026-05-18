<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    protected $fillable = ['name', 'email', 'password', 'role'];
    protected $hidden = ['password', 'remember_token'];
    protected function casts(): array { return ['password' => 'hashed']; }

    public function properties() { return $this->hasMany(Property::class, 'seller_id'); }
    public function reservations() { return $this->hasMany(PropertyReservation::class, 'buyer_id'); }
    public function inquiries() { return $this->hasMany(PropertyInquiry::class, 'buyer_id'); }
}
