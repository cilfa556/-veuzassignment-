<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'company_id',
        'mobile_number',
        'image',
        'join_date',
        'created_by',
        'updated_by',
    ];

      protected $casts = [
        'join_date' => 'date',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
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
