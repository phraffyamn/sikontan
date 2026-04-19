<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KnowledgeBase extends Model
{
    protected $fillable = ['title', 'category', 'content', 'is_active', 'sort_order'];

    protected $casts = ['is_active' => 'boolean'];
}
