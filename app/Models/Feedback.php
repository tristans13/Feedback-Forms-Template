<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    protected $table = 'feedbacks';
    protected $fillable = [
        'service_point_id',
        'qr_code_id',
        'transaction_id',
        'ticket_code',
        'rating',
        'answers',
        'tags',
        'comment',
        'system_comment',
        'is_impactful',
        'acknowledged_at',
        'acknowledged_by',
        'impact_notes',
        'status',
        'client_name',
        'client_date',
        'client_sex',
        'client_age',
        'client_region',
        'service_availed',
        'client_timestamp',
        'ip_address',
        'session_hash',
    ];

    protected $casts = [
        'answers' => 'array',
        'tags' => 'array',
        'is_impactful' => 'boolean',
        'client_timestamp' => 'datetime',
    ];
}
