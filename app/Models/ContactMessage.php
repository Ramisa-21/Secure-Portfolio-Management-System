<?php

// app/Models/ContactMessage.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = [
        'sender_id','recipient_id','recipient_type',
        'name','email','phone','subject','message','status'
    ];

    public function sender()   { return $this->belongsTo(User::class, 'sender_id'); }
    public function recipient(){ return $this->belongsTo(User::class, 'recipient_id'); }
}
