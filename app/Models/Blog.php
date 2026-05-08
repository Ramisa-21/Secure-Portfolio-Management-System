<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Blog extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | ✅ Mass Assignable Fields
    |--------------------------------------------------------------------------
    */
    protected $fillable = [

        'user_id',

        'title',

        'content',

        'category',

        'image',

        'external_link',

        /*
        |--------------------------------------------------------------------------
        | 🔑 RSA Key Version
        |--------------------------------------------------------------------------
        */
        'key_version',
    ];

    /*
    |--------------------------------------------------------------------------
    | 📅 Casts
    |--------------------------------------------------------------------------
    */
    protected $casts = [
        'published_at' => 'datetime',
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

    /*
    |--------------------------------------------------------------------------
    | 🖼 Cover URL
    |--------------------------------------------------------------------------
    */
    public function getCoverUrlAttribute(): ?string
    {
        return $this->image_path
            ? Storage::url($this->image_path)
            : null;
    }
}