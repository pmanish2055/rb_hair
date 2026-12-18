<?php

namespace App\Http\Requests\SuperAdmin\SiteSetting;

use Illuminate\Foundation\Http\FormRequest;

class SiteSettingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'title'=>'required',
            'email'=>'required',
            'tel_no'=>'required',
            'address'=>'required',
            'image'=>'sometimes|mimes:jpeg,jpg,png,gif',
            'footer_image'=>'sometimes|mimes:jpeg,jpg,png,gif',
            'iso_image'=>'sometimes|mimes:jpeg,jpg,png,gif',
            'image_1'=>'sometimes|mimes:jpeg,jpg,png,gif',
            'image_2'=>'sometimes|mimes:jpeg,jpg,png,gif',
            'cloud_1'=>'sometimes|mimes:jpeg,jpg,png,gif',
            'cloud_2'=>'sometimes|mimes:jpeg,jpg,png,gif',
            'cloud_3'=>'sometimes|mimes:jpeg,jpg,png,gif',
            'stripe_enabled'=>'nullable|in:yes,no',
            'stripe_mode'=>'nullable|in:test,live',
            'stripe_publishable_key'=>['nullable','string','max:255', function ($attribute, $value, $fail) {
                if (trim((string) $value) !== '' && !preg_match('/^pk_(test|live)_[A-Za-z0-9]+$/', trim((string) $value))) {
                    $fail('The publishable key must look like pk_test_... or pk_live_...');
                }
            }],
            'stripe_secret_key'=>['nullable','string','max:255', function ($attribute, $value, $fail) {
                if (trim((string) $value) !== '' && !preg_match('/^(sk|rk)_(test|live)_[A-Za-z0-9]+$/', trim((string) $value))) {
                    $fail('The secret key must look like sk_test_... or sk_live_...');
                }
            }],
            'stripe_webhook_secret'=>['nullable','string','max:255', function ($attribute, $value, $fail) {
                if (trim((string) $value) !== '' && !preg_match('/^whsec_[A-Za-z0-9]+$/', trim((string) $value))) {
                    $fail('The webhook signing secret must look like whsec_...');
                }
            }],
            'stripe_currency'=>'nullable|string|size:3',
            'stripe_deposit_amount'=>'nullable|numeric|min:0|max:100000',
            'stripe_description'=>'nullable|string|max:255',

        ];
    }

    /**
     * Stripe-specific checks against the effective settings (submitted values
     * merged over the saved ones, since blank secret fields mean "keep saved").
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $saved = $this->route('id')
                ? \App\Models\Model\SuperAdmin\SiteSetting\SiteSetting::find($this->route('id'))
                : null;

            $candidate = new \App\Models\Model\SuperAdmin\SiteSetting\SiteSetting();
            foreach (['stripe_enabled', 'stripe_mode', 'stripe_publishable_key', 'stripe_secret_key', 'stripe_webhook_secret', 'stripe_currency', 'stripe_deposit_amount'] as $field) {
                $value = $this->input($field);
                if (($value === null || $value === '') && $saved) {
                    $value = $saved->getAttribute($field);
                }
                $candidate->setAttribute($field, $value);
            }
            if (!$candidate->getAttribute('stripe_currency')) {
                $candidate->setAttribute('stripe_currency', 'aud');
            }
            if ($candidate->getAttribute('stripe_mode') === null || $candidate->getAttribute('stripe_mode') === '') {
                $candidate->setAttribute('stripe_mode', 'test');
            }

            $stripe = new \App\Services\Stripe\StripeService($candidate);
            $enabled = (string) $candidate->getAttribute('stripe_enabled') === 'yes';
            $problems = $stripe->configurationProblems();

            foreach ($problems as $problem) {
                $field = 'stripe_enabled';
                if (strpos($problem, 'Publishable key') === 0) {
                    $field = 'stripe_publishable_key';
                } elseif (strpos($problem, 'Secret key') === 0) {
                    $field = 'stripe_secret_key';
                } elseif (strpos($problem, 'Deposit amount') === 0) {
                    $field = 'stripe_deposit_amount';
                }
                // Missing/mismatched keys are always worth flagging; deposit
                // and completeness only block saving while payments are on.
                if ($enabled || strpos($problem, 'mode but Stripe Mode') !== false || strpos($problem, 'does not look like') !== false) {
                    $validator->errors()->add($field, $problem);
                }
            }

            if ($enabled && trim((string) $candidate->getAttribute('stripe_publishable_key')) === '') {
                $validator->errors()->add('stripe_publishable_key', 'A publishable key is required to enable online payments.');
            }
            if ($enabled && trim((string) $candidate->getAttribute('stripe_secret_key')) === '') {
                $validator->errors()->add('stripe_secret_key', 'A secret key is required to enable online payments.');
            }
        });
    }
}
