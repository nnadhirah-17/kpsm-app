<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicalRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'registration_id',
        'diagnosis',
        'action',
        'total_cost',
    ];

    public function registration()
    {
        return $this->belongsTo(Registration::class);
    }

    public function medicines()
    {
        return $this->belongsToMany(Medicine::class, 'medical_record_medicines')
                    ->withPivot('qty', 'price_at_transaction')
                    ->withTimestamps();
    }
}