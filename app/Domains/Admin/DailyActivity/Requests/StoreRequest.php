<?php

namespace App\Domains\Admin\DailyActivity\Requests;

use Illuminate\Foundation\Http\FormRequest;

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

            'project_id' => ['nullable', 'exists:projects,id'],

            'other_description' => [
                'nullable',
                'string',
                'max:255',
                'required_if:project_id,other' // optional logic (explained below)
            ],

            'report_date' => [
                'required',
                'date',
                'before_or_equal:today'
            ],

            'work_hours' => [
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

            'project_id.exists' => 'Selected project is invalid.',

            'other_description.required_if' => 'Description is required when project is Other.',

            'report_date.required' => 'Report date is required.',
            'report_date.before_or_equal' => 'Report date cannot be future.',

            'work_hours.required' => 'Work hours is required.',
            'work_hours.min' => 'Minimum 0.5 hour required.',
            'work_hours.max' => 'Maximum 24 hours allowed.',
        ];
    }

    public function attributes()
    {
        return [
            'user_id' => 'user',
            'project_id' => 'project',
            'other_description' => 'description',
            'report_date' => 'report date',
            'work_hours' => 'work hours',
        ];
    }
}