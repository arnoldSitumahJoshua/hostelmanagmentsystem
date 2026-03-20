<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'registration_number',
        'password',
        'is_admin',
        'phone',
        'address',
        'avatar',
        'gender',
    ];

    
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'gender' => 'string',
        ];
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function isStudent()
    {
        return !$this->is_admin;
    }

    public function isAdmin()
    {
        return $this->is_admin;
    }
}
