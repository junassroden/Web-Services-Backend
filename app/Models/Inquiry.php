<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inquiry extends Model
{
    public const STATUSES = ['new', 'contacted', 'closed'];

    protected $fillable = [
        'name', 'email', 'phone', 'business_name', 'package_id',
        'budget', 'message', 'status', 'ip_address',
    ];

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }
}
