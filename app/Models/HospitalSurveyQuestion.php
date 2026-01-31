<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HospitalSurveyQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'code','label','group','sort_order','options','is_active'
    ];

    protected $casts = [
        'options' => 'array',
        'is_active' => 'boolean',
    ];
}
