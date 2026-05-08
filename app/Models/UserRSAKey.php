<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRSAKey extends Model
{
    protected $table = 'user_rsa_keys';
    protected $fillable = [

        'user_id',

        'version',

        'public_key',

        'private_key',

        'is_active',

        'expires_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}