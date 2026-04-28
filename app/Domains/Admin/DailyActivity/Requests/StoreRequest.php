<?php

namespace App\Domains\Admin\DailyActivity\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // dd($this->all());
        if ($this->has('logs')) {

            $logs = $this->logs;

            foreach ($logs as $key => $log) {

                if (!empty($log['hours']) && strpos($log['hours'], ':') !== false) {

                    [$h, $m] = explode(':', $log['hours']);

                    $hours = ((int)$h) + ((int)$m / 60);

                    $logs[$key]['hours'] = round($hours, 2);
                }
            }

            $this->merge([
                'logs' => $logs
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', 'exists:users,id'],

            'project_id' => ['required', 'exists:projects,id'],

            'report_date' => ['required', 'date', 'before_or_equal:today'],

            'logs' => ['required', 'array', 'min:1'],

            'logs.*.category_id' => ['required', 'exists:categories,id'],

            'logs.*.task_name' => ['required', 'string', 'max:255'],

            //  now numeric safe
            'logs.*.hours' => ['required', 'numeric', 'min:0.01'],
        ];
    }

    public function messages(): array
    {
        return [
            'logs.required' => 'At least one task is required.',

            'logs.*.category_id.required' => 'Category is required.',
            'logs.*.category_id.exists' => 'Invalid category selected.',

            'logs.*.task_name.required' => 'Task name is required.',

            'logs.*.hours.required' => 'Hours is required.',
            'logs.*.hours.numeric' => 'Hours must be numeric.',
            'logs.*.hours.min' => 'Minimum task hours is 0.01.',
        ];
    }
}