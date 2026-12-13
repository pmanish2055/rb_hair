<?php

namespace App\Http\Requests\SuperAdmin\Email;

use App\Models\Model\SuperAdmin\Email\EmailTemplate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmailTemplateRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $templateId = $this->route('id');
        $isCreate = $this->route() && $this->route()->getName() === 'email-template.store';

        $serviceRule = ['required', Rule::in(array_keys(EmailTemplate::serviceOptions()))];
        if ($isCreate) {
            // One template per service.
            $serviceRule[] = Rule::unique('email_templates', 'service_key');
        } else {
            $serviceRule[] = Rule::unique('email_templates', 'service_key')->ignore($templateId);
        }

        return [
            'service_key' => $serviceRule,
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
            'is_enabled' => 'nullable|boolean',
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'is_enabled' => $this->boolean('is_enabled') ? 1 : 0,
        ]);
    }
}
