<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConsultationRequest extends Model
{
    protected $fillable = [
        'name',
        'company',
        'email',
        'phone',
        'service_interest',
        'brief',
        'source_page',
        'status',
        'admin_notes',
    ];
}
