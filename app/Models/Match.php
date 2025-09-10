<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Match extends Model
{
    use HasFactory;

    // Define fillable columns or guarded
    protected $fillable = ['user_id', 'matched_user_id', 'blocked'];

    // Optionally, define relationship to matched user
    public function matchedUser()
    {
        return $this->belongsTo(User::class, 'matched_user_id');
    }

    // Define relationship back to owner user
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
