<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | ✅ Mass Assignable Fields
    |--------------------------------------------------------------------------
    */
    protected $fillable = [

        'title',

        'description',

        'technology_tags',

        'image',

        'github_link',

        'live_demo_link',

        'user_id',

        /*
        |--------------------------------------------------------------------------
        | 🔑 RSA Key Version
        |--------------------------------------------------------------------------
        */
        'key_version',
    ];

    /*
    |--------------------------------------------------------------------------
    | 👤 User Relationship
    |--------------------------------------------------------------------------
    */
    public function user()
    {
        return $this->belongsTo(
            User::class
        );
    }
}