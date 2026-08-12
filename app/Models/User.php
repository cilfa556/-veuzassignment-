<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'timezone',
        'is_admin',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_admin' => 'boolean',
    ];

       public function isAdmin()
    {
        return $this->is_admin === true;
    }
      public function createdCompanies()
    {
        return $this->hasMany(Company::class, 'created_by');
    }
    public function updatedCompanies()
    {
        return $this->hasMany(Company::class, 'updated_by');
    }
      public function createdEmployees()
    {
        return $this->hasMany(Employee::class, 'created_by');
    }
     public function updatedEmployees()
    {
        return $this->hasMany(Employee::class, 'updated_by');
    }

}
