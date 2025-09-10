<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;
use App\Models\Group;

class GroupMessage extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'group_id',
        'sender_id',
        'message',
        'media_path',
        'media_type',
    ];

    /**
     * Attributes that should be appended when converting to arrays or JSON.
     */
    protected $appends = ['media_url'];

    /**
     * Cast attributes to native types.
     */
    protected $casts = [
        'group_id' => 'integer',
        'sender_id' => 'integer',
    ];

    /**
     * The group this message belongs to.
     */
    public function group()
    {
        return $this->belongsTo(Group::class, 'group_id');
    }

    /**
     * The user who sent the message.
     */
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /**
     * Accessor: Get full URL of the media file.
     * Will return null if no file exists or if the file is missing in storage.
     *
     * @return string|null
     */
    public function getMediaUrlAttribute()
    {
        if ($this->media_path && file_exists(storage_path('app/public/' . $this->media_path))) {
            return asset('storage/' . $this->media_path);
        }

        return null;
    }
}
