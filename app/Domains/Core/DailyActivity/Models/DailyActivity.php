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
        'other_description',
        'report_date',
        'work_hours',
    ];

    protected $casts = [
        'report_date' => 'date',
        'work_hours'  => 'decimal:2',
    ];

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function ($model) {
            $model->uuid = (string) Str::uuid();
        });
    }

    // ─── Relationships ────────────────────────────

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    // ─── Accessors ────────────────────────────────

    public function getProjectLabelAttribute(): string
    {
        if ($this->project_id && $this->project) {
            if (strtolower($this->project->name) === 'other') {
                return 'Other ( ' . $this->other_description . ' )';
            }
            return $this->project->name;
        }
        return $this->other_description ?? '—';
    }

    public function getFormattedWorkHoursAttribute(): string
    {
        $hours   = (int) $this->work_hours;
        $minutes = round(($this->work_hours - $hours) * 60);
        return sprintf('%02d:%02d', $hours, $minutes);
    }
}
