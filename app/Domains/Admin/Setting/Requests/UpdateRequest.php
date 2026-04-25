<?php

namespace App\Domains\Admin\Setting\Requests;

use App\Rules\NoMultipleSpacesRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
    public function rules()
    {
        $rules = [];
        
        $rules['setting_type'] = ['required', 'in:web,content,support,early_access']; //  UPDATED

        if ($this->setting_type == 'web') {
            $rules['site_logo'] = ['image', 'mimes:jpeg,png,jpg,PNG,JPG'];
            $rules['favicon'] = ['image', 'mimes:jpeg,png,jpg,ico,PNG,JPG', 'max:2048'];
            $rules['member_event_attend_gap'] = ['required', 'integer'];
        } else if ($this->setting_type == 'content') {
            $rules['site_about'] = ['nullable', 'file', 'mimes:pdf', 'max:2048'];
            $rules['site_privacy_policy_en'] = ['nullable', 'file', 'mimes:pdf', 'max:2048'];
            $rules['site_privacy_policy_fr'] = ['nullable', 'file', 'mimes:pdf', 'max:2048'];
            $rules['site_privacy_policy_de'] = ['nullable', 'file', 'mimes:pdf', 'max:2048'];
            $rules['site_privacy_policy_it'] = ['nullable', 'file', 'mimes:pdf', 'max:2048'];
            $rules['site_term_and_condition_en'] = ['nullable', 'file', 'mimes:pdf', 'max:2048'];
            $rules['site_term_and_condition_fr'] = ['nullable', 'file', 'mimes:pdf', 'max:2048'];
            $rules['site_term_and_condition_de'] = ['nullable', 'file', 'mimes:pdf', 'max:2048'];
            $rules['site_term_and_condition_it'] = ['nullable', 'file', 'mimes:pdf', 'max:2048'];
        }  
        //  NEW: Validation for SUPPORT settings
        else if ($this->setting_type == 'support') {
            //  Changed field names to match Blade form inputs
            $rules['support_email'] = ['required', 'email'];
            $rules['support_contact'] = ['required', 'regex:/^\+?[0-9]{7,15}$/'];
        }
        else if ($this->setting_type == 'early_access') {
            $rules['early_access_title'] = ['required', 'string', 'max:255', new NoMultipleSpacesRule()];
            $rules['early_access_body'] = ['required', 'string'];
            $rules['early_access_footer'] = ['nullable', 'string', 'max:255', new NoMultipleSpacesRule()];
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'site_logo.image' => 'The site logo must be an image.',
            'site_logo.mimes' => 'The site logo must be jpeg, png, or jpg.',
            'favicon.image' => 'The favicon must be an image.',
            'favicon.mimes' => 'The favicon must be jpeg, png, jpg, or ico.',

             //  SUPPORT messages
            //  SUPPORT messages (Updated names)
            'support_email.required' => 'The support email is required.',
            'support_email.email' => 'Please enter a valid support email address.',
            'support_contact.required' => 'The contact number is required.',
            'support_contact.regex' => 'Please enter a valid contact number (only digits, may include +).',

            'early_access_title.required' => 'The early access title is required.',
            'early_access_body.required'  => 'The early access body is required.',

        ];
    }

    public function attributes()
    {
        return [
            'member_event_attend_gap' => "minimum time gap between events"
        ];
    }
}
