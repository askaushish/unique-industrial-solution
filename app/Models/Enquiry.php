<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'company_name',
        'email',
        'phone',
        'subject',
        'product_name',
        'quantity',
        'city',
        'use_case',
        'urgency',
        'source',
        'message',
        'status',
        'priority',
        'follow_up_at',
        'last_contacted_at',
        'admin_notes',
    ];

    protected $casts = [
        'follow_up_at' => 'datetime',
        'last_contacted_at' => 'datetime',
    ];
}