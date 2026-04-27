<?php

namespace App\Domains\Core\DailyActivity\Models;

use Illuminate\Database\Eloquent\Model;
use App\Domains\Core\User\Models\User;
use App\Domains\Core\Project\Models\Project;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class DailyActivity extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'daily_activities';

    protected $fillable = [
        'uuid',
        'user_id',
        'project_id',
        'report_date',
        'total_hours',
    ];

    protected $casts = [
        'report_date' => 'date',
        'total_hours' => 'decimal:2',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            $model->uuid = (string) Str::uuid();
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function logs()
    {
        return $this->hasMany(
            DailyActivityLog::class,
            'daily_activity_id'
        );
    }

    public function getProjectLabelAttribute(): string
    {
        return $this->project?->title ?? '—';
    }

    public function getFormattedWorkHoursAttribute(): string
    {
        $hours = (int) $this->total_hours;

        $minutes = round(
            ($this->total_hours - $hours) * 60
        );

        return sprintf('%02d:%02d', $hours, $minutes);
    }
}