<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MessageChat extends Model
{
    use HasFactory;

    protected $table = 'messages_chat';

    protected $fillable = ['user_id', 'question', 'reponse'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
