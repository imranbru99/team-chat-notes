<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamChatNote extends Model
{
    protected $table = 'team_chat_notes';

    protected $fillable = ['channel', 'decision', 'on_date', 'keeper'];

    protected $casts = ['on_date' => 'date'];
}
