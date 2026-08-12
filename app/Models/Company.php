<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'logo',
        'contact_number',
        'annual_turnover',
        'created_by',
        'updated_by',
    ];

     public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
     public function getCreatedAtAttribute($value)
    {
        $timezone = auth()->user()?->timezone ?? 'Asia/Kolkata';
        return \Carbon\Carbon::parse($value)->timezone($timezone);
    }

    public function getUpdatedAtAttribute($value)
    {
        $timezone = auth()->user()?->timezone ?? 'Asia/Kolkata';
        return \Carbon\Carbon::parse($value)->timezone($timezone);
    }
}
