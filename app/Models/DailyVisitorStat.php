<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyVisitorStat extends Model
{
    use HasFactory;

    protected $table = 'daily_visitor_stats';

    protected $fillable = [
        'stat_date',
        'total_pageviews',
        'unique_visitors',
        'desktop_views',
        'mobile_views',
        'tablet_views',
        'new_leads_count',
    ];

    protected $casts = [
        'stat_date' => 'date',
        'total_pageviews' => 'integer',
        'unique_visitors' => 'integer',
        'desktop_views' => 'integer',
        'mobile_views' => 'integer',
        'tablet_views' => 'integer',
        'new_leads_count' => 'integer',
    ];
}

