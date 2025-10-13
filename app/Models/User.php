<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'email',
        'password',
        'user_type',
        'first_name',
        'last_name',
        'gender',
        'contact_number',
        'birth_date',
    ];

    public function customer()
    {
        return $this->hasOne(Customer::class);
    }

    public function carOwner()
    {
        return $this->hasOne(CarOwner::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'customer_id');
    }

    public function autos()
    {
        return $this->hasMany(Auto::class, 'user_id');
    }

    public function suvs()
    {
        return $this->hasMany(Suv::class, 'user_id');
    }

    public function vans()
    {
        return $this->hasMany(Van::class, 'user_id');
    }

    public function reportsAsReporter()
    {
        return $this->hasMany(Report::class, 'reporter_id');
    }

    public function reportsAsReported()
    {
        return $this->hasMany(Report::class, 'reported_id');
    }

    public function reports()
    {
        return $this->hasMany(Report::class, 'reported_id');
    }

    public function getNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
}
