<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class leave extends Model
{
    protected $fillable = [
    'leave_no',
    'user_id',
    'leave_type',
    'start_date',
    'end_date',
    'reason',
    'status',
    'admin_remark'
];

public function user()
{
    return $this->belongsTo(\App\Models\User::class);
}
}
