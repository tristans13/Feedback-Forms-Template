<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RetailFeedback extends Model
{
    use HasFactory;

    protected $table = 'retail_feedbacks';

    protected $fillable = [
        'service_point_id',
        'qr_code_id',
        'transaction_id',
        'ticket_code',
        'rating',
        'answers',
        'tags',
        'comments',
        'system_comment',
        'is_impactful',
        'acknowledged_at',
        'acknowledged_by',
        'impact_notes',
        'status',
        'customer_name',
        'visit_date',
        'sex',
        'age',
        'region',
        'customer_type',
        'store_department',
        'client_timestamp',
        'ip_address',
        'session_hash'
    ];

    protected $casts = [
        'answers' => 'array',
        'tags' => 'array',
        'is_impactful' => 'boolean',
        'client_timestamp' => 'datetime',
        'acknowledged_at' => 'datetime',
    ];
}
