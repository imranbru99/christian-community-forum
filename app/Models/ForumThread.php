<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ForumThread extends Model
{
    protected $table = 'forum_threads';

    protected $fillable = ['thread_title', 'opened_on', 'ministry', 'author_name', 'closed', 'replies', 'moderator_note'];

    protected $casts = ['opened_on' => 'date', 'closed' => 'boolean'];
}
