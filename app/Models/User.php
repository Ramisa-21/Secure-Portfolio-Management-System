<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'profile_picture',
        'public_key',
        'private_key',
        'skills',
        'experience',
        'ecc_public_key',
        'ecc_private_key',
        'data_mac', 
    ];
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    
    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    
    public function blogs()
    {
        return $this->hasMany(Blog::class);
    }
    

    public function checklists()
    {
        return $this->hasMany(Checklist::class);

    }

    public function receivedComments()
    {
        return $this->hasMany(Comment::class, 'user_id');
    }

    public function givenComments()
    {
        return $this->hasMany(Comment::class, 'commenter_id');
    }
    public function rsaKeys()
    {
    return $this->hasMany(UserRSAKey::class);
    }



    
}
