<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactSubmission extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'phone',
        'company',
        'email',
        'country',
        'budget',
        'interested_in',
        'message',
        'consent',
        'source_url',
    ];

    protected $casts = [
        'interested_in' => 'array',
        'consent' => 'boolean',
        'budget' => 'decimal:2',
    ];
}
