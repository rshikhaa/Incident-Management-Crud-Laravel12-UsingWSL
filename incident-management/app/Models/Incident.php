<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Incident extends Model
{
    protected $fillable = [

    'incident_id',
    'user_id',
    'type',
    'reporter_name',
    'details',
    'priority',
    'status',
    'reported_at',
];

}
