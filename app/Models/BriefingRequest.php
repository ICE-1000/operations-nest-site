<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BriefingRequest extends Model
{
    protected $guarded = [];

    public const STATUSES = ['new' => 'New', 'contacted' => 'Contacted', 'scheduled' => 'Scheduled', 'closed' => 'Closed'];
}
