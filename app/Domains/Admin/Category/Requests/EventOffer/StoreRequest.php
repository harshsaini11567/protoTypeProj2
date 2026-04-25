<?php

namespace App\Domains\Admin\Category\Requests\EventOffer;

use App\Domains\Core\Category\Models\Category;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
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
        $category = Category::where('uuid', $this->category_id)->first();
        return [
            'name' => ['required', 'string', 'max:255', 'unique:event_offers,name,NULL,id,category_id,' . ($category->id ?? 0) . ',deleted_at,NULL'],

            'category_id' => ['required', 'exists:categories,uuid,deleted_at,NULL'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => strtolower(trans('cruds.event_offer.fields.name')),
            'category_id' => strtolower(trans('cruds.event_offer.fields.category_id')),
        ];
    }
}
