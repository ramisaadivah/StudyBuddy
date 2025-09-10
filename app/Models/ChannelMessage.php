<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChannelMessage extends Model
{
    use HasFactory;

    // Mass assignable fields
    protected $fillable = [
        'channel_id',
        'user_id',
        'message',
    ];

    /**
     * The user who sent this message.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The channel this message belongs to.
     */
    public function channel()
    {
        return $this->belongsTo(TutorChannel::class, 'channel_id');
    }
}

