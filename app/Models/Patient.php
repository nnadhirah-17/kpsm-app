<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'nik',
        'name',
        'address',
        'phone',
        'birth_date',
        'gender', // 'L' atau 'P'
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function getAgeAttribute()
    {
        return Carbon::parse($this->birth_date)->age;
    }

    public function getGenderTextAttribute()
    {
        return $this->gender == 'L' ? 'Laki-laki' : 'Perempuan';
    }
}