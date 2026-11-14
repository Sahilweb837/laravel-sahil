<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SiteVisitor extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $table = 'site_visitors';

    protected $fillable = [
        'session_id',
        'user_id',
        'ip_hash',
        'page_url',
        'route_name',
        'referer',
        'device_type',
        'browser',
        'operating_system',
        'visited_at',
    ];

    protected $casts = [
        'visited_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

