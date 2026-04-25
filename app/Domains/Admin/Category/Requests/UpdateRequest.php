<?php

namespace App\Domains\Admin\Category\Requests;

use App\Rules\NoMultipleSpacesRule;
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
        $categoryId = $this->route('category'); // this gets the ID from the route

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                new NoMultipleSpacesRule,
                'unique:categories,name,' . $categoryId . ',uuid,deleted_at,NULL', // ignore current record
            ],
        ];
    }


    public function attributes()
    {
        return [
            'name' => strtolower(trans('cruds.category.fields.name')),
        ];
    }
}
