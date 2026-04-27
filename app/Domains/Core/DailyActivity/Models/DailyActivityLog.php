<?php

namespace App\Domains\Core\DailyActivity\Models;


use Illuminate\Database\Eloquent\Model;
use App\Domains\Core\Category\Models\Category;

class DailyActivityLog extends Model
{
    protected $fillable = [
        'daily_activity_id',
        'category_id',
        'task_name',
        'hours',
    ];

    public function dailyActivity()
    {
        return $this->belongsTo(DailyActivity::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}