<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'status',
        'module_settings', // json configuration of enabled modules per tenant
        'security_settings', // json configuration for login/security options
    ];

    protected $casts = [
        'module_settings' => 'array',
        'security_settings' => 'array',
    ];
}
