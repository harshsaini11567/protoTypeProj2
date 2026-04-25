<?php

namespace App\Domains\Core\Project\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
    'uuid',
    'name',
    'description',
    'status',
    'created_by',
];

public function getRouteKeyName()
{
    return 'uuid';
}
}
