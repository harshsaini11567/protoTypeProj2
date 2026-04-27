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
        // dd($this->all());
        return [
            'user_id' => [
                'required',
                'exists:users,id'
            ],

            'project_id' => [
                'required',
                'exists:projects,id'
            ],

            'report_date' => [
                'required',
                'date',
                'before_or_equal:today'
            ],

            'logs' => [
                'required',
                'array',
                'min:1'
            ],

            'logs.*.category_id' => [
                'required',
                'exists:categories,id'
            ],

            'logs.*.task_name' => [
                'required',
                'string',
                'max:255'
            ],

            'logs.*.hours' => [
                'required',
                'numeric',
                'min:0.5'
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'logs.required' => 'At least one task is required.',

            'logs.*.category_id.required' => 'Category is required.',
            'logs.*.category_id.exists'   => 'Invalid category selected.',

            'logs.*.task_name.required' => 'Task name is required.',
            'logs.*.task_name.string'   => 'Task name must be a string.',

            'logs.*.hours.required' => 'Hours is required.',
            'logs.*.hours.numeric'  => 'Hours must be numeric.',
            'logs.*.hours.min'      => 'Minimum task hours is 0.5.',
        ];
    }
}