<?php

namespace App\Domains\Admin\SubscriptionPlan\Requests;

use App\Rules\NoMultipleSpacesRule;
use Illuminate\Foundation\Http\FormRequest;

class SubscriptionPlanStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'  => ['required', 'string', 'max:255', new NoMultipleSpacesRule, 'unique:subscription_plans,name,NULL,id,deleted_at,NULL'],
            'price'  => ['required', 'numeric','min:0'],
            'features'  => ['required', 'array'],
            'features.events_per_month' => 'required|in:1,unlimited',
            'features.placement' => 'required',
            'features.invitations' => 'required',
            'features.support' => 'required',
            'features.cancellation' => 'required',
        ];
    }

    public function attributes()
    {
        return [
            'name'      => strtolower(trans('cruds.subscription_plan.fields.name')),
            'price'     => strtolower(trans('cruds.subscription_plan.fields.price')),
            'features.events_per_month'  => strtolower(trans('cruds.subscription_plan.fields.events_per_month')),
            'features.placement'  => strtolower(trans('cruds.subscription_plan.fields.placement')),
            'features.invitations'  => strtolower(trans('cruds.subscription_plan.fields.invitations')),
            'features.support'  => strtolower(trans('cruds.subscription_plan.fields.support')),
            'features.cancellation'  => strtolower(trans('cruds.subscription_plan.fields.cancellation')),
        ];
    }
}
