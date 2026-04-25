<?php

namespace App\Domains\Admin\Category\Requests\EventRule;

use App\Domains\Core\Category\Models\Category;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // update if you want permission checks
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $eventRuleUuid = $this->route('event_rule');
        $category = Category::where('uuid', $this->category_id)->first();
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                // 'unique:event-rules,name,' . $eventRuleUuid . ',uuid,deleted_at,NULL', // ignore current record
                'unique:event_rules,name,' . $eventRuleUuid . ',uuid,category_id,' . ($category->id ?? 0) . ',deleted_at,NULL'
            ],

            'category_id' => ['required', 'exists:categories,uuid,deleted_at,NULL'],
        ];
    }


    public function attributes()
    {
        return [
            'name' => strtolower(trans('cruds.event_rule.fields.name')),
            'category_id' => strtolower(trans('cruds.event_rule.fields.category_id')),
        ];
    }
}
