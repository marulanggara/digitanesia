<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $guarded = [];

    public const TIMELINES = ['ASAP', '1–3 months', 'Flexible'];

    protected $casts = ['read_at' => 'datetime'];
}
