<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TutorChannel extends Model
{
    use HasFactory;

    // Mass assignable fields
    protected $fillable = [
        'tutor_id',
        'subject',
    ];

    /**
     * The tutor user that owns this channel.
     */
    public function tutor()
    {
        return $this->belongsTo(User::class, 'tutor_id');
    }

    /**
     * Messages within this channel.
     */
    public function messages()
    {
        return $this->hasMany(ChannelMessage::class, 'channel_id');
    }
}
