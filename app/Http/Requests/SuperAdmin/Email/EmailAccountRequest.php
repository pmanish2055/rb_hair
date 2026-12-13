<?php

namespace App\Http\Requests\SuperAdmin\Email;

use App\Models\Model\SuperAdmin\Email\EmailAccount;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmailAccountRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $accountId = $this->route('id');
        $isCreate = $this->route() && $this->route()->getName() === 'email-account.store';

        return [
            'label' => 'required|string|max:255',
            'email_address' => 'required|email|max:255',
            'sender_name' => 'nullable|string|max:255',
            'smtp_host' => 'required|string|max:255',
            'smtp_port' => 'required|integer|min:1|max:65535',
            'smtp_username' => 'nullable|string|max:255',
            'smtp_password' => ($isCreate ? 'required' : 'nullable') . '|string|max:255',
            'encryption' => 'required|in:' . implode(',', array_keys(EmailAccount::encryptionOptions())),
            'is_default' => 'nullable|boolean',
            'status' => 'required|in:active,in_active',
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'is_default' => $this->boolean('is_default') ? 1 : 0,
        ]);
    }
}
