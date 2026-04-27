<?php

namespace App\Domains\Admin\DailyActivity\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Domains\Core\Project\Models\Project;

class StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', 'exists:users,id'],

            // ✅ Only allow ACTIVE projects
            'project_id' => [
                'nullable',
                Rule::exists('projects', 'id')->where(function ($query) {
                    $query->where('status', 'active');
                }),
            ],

            // ✅ "Other" logic based on project name
            'other_description' => [
                'nullable',
                'string',
                'max:255',
                Rule::requiredIf(function () {
                    if (!$this->project_id) return false;

                    $project = Project::find($this->project_id);

                    return $project && strtolower($project->name) === 'other';
                }),
            ],

            'report_date' => [
                'required',
                'date',
                'before_or_equal:today'
            ],

            'total_hours' => [
                'required',
                'numeric',
                'min:0.5',
                'max:24'
            ],
        ];
    }

    public function messages()
    {
        return [
            'user_id.required' => 'User is required.',
            'user_id.exists' => 'Selected user is invalid.',

            'project_id.exists' => 'Selected project is invalid or inactive.',

            'other_description.required' => 'Description is required when project is Other.',

            'report_date.required' => 'Report date is required.',
            'report_date.before_or_equal' => 'Report date cannot be future.',

            'total_hours.required' => 'Work hours is required.',
            'total_hours.min' => 'Minimum 0.5 hour required.',
            'total_hours.max' => 'Maximum 24 hours allowed.',
        ];
    }

    public function attributes()
    {
        return [
            'user_id' => 'user',
            'project_id' => 'project',
            'other_description' => 'description',
            'report_date' => 'report date',
            'total_hours' => 'work hours',
        ];
    }
}