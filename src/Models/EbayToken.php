<?php

namespace SandyLake\EbayIntegration\Models;

use Illuminate\Database\Eloquent\Model;

class EbayToken extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'ebay_tokens';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'access_token',
        'expires_in',
        'expires_at',
        'token_type',
        'refresh_token',
        'refresh_token_expires_in',
        'refresh_token_expires_at',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'expires_at' => 'datetime',
        'refresh_token_expires_at' => 'datetime',
    ];
}
