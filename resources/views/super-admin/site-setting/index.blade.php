@extends('layouts.super-admin.layouts')
@section('page-specific-css')
    <!-- Bootstrap Select Css -->
@stop
@section('content')
    <div class="pcoded-main-container">
        <div class="pcoded-wrapper">
            <div class="pcoded-content">
                <div class="pcoded-inner-content">
                    <!-- [ breadcrumb ] start -->
                    <div class="page-header">
                        <div class="page-block">
                            <div class="row align-items-center">
                                <div class="col-md-12">
                                    <div class="page-header-title">
                                        <h5 class="m-b-10">Site Setting</h5>
                                    </div>
                                    <ul class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{route('superadmin.dashboard')}}"><i class="feather icon-home"></i></a></li>
                                        <li class="breadcrumb-item"><a href="{{route('superadmin.dashboard')}}">Dashboard</a></li>
                                        <li class="breadcrumb-item"><a href="javascript:">Site Setting</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <form method="post" action="{{route('site-setting.update',$siteSetting->id)}}" enctype="multipart/form-data" autocomplete="off" data-parsley-validate novalidate>
                        {!! csrf_field() !!}
                        <div class="main-body">
                            <div class="page-wrapper">
                                <!-- [ Main Content ] start -->
                                <div class="row">
                                    <div class="col-sm-12">
                                        <ul class="nav nav-tabs mb-3" id="siteSettingTabs" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active text-uppercase" id="tab-company-tab" data-toggle="tab" href="#tab-company" role="tab" aria-controls="tab-company" aria-selected="true">Company Details</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link text-uppercase" id="tab-payment-tab" data-toggle="tab" href="#tab-payment" role="tab" aria-controls="tab-payment" aria-selected="false">Payment (Stripe)</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link text-uppercase" id="tab-email-tab" data-toggle="tab" href="#tab-email" role="tab" aria-controls="tab-email" aria-selected="false">Email Settings</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link text-uppercase" id="tab-social-tab" data-toggle="tab" href="#tab-social" role="tab" aria-controls="tab-social" aria-selected="false">Social &amp; Content</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link text-uppercase" id="tab-seo-tab" data-toggle="tab" href="#tab-seo" role="tab" aria-controls="tab-seo" aria-selected="false">SEO</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link text-uppercase" id="tab-media-tab" data-toggle="tab" href="#tab-media" role="tab" aria-controls="tab-media" aria-selected="false">Media</a>
                                            </li>
                                        </ul>

                                        <div class="tab-content" id="siteSettingTabsContent">
                                            <div class="tab-pane fade show active" id="tab-company" role="tabpanel" aria-labelledby="tab-company-tab">
                                                <div class="row">
                                        <div class="col-sm-12">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h5>Details</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                           <div class="form-group">
                                                                <label>Title</label>
                                                                <input type="text" class="form-control" name="title" id="title" value="{{ old('title', isset($siteSetting->title) ? $siteSetting->title: '')}}" placeholder="Enter Site Title" parsley-trigger="change" required>
                                                            </div>
                                                            <span class="text-danger">{{ $errors->first('title') }}</span>
                                                            <div class="form-group">
                                                                <label>E-mail</label>
                                                                <input type="email" class="form-control" name="email" id="email" value="{{ old('email', isset($siteSetting->email) ? $siteSetting->email: '')}}" placeholder="Enter Email" parsley-trigger="change" required>
                                                            </div>
                                                            <span class="text-danger">{{ $errors->first('email') }}</span>
                                                            <div class="form-group">
                                                                <label>Second E-mail</label>
                                                                <input type="email" class="form-control" name="email_2" id="email_2" value="{{ old('email_2', isset($siteSetting->email_2) ? $siteSetting->email_2: '')}}" placeholder="Enter Second Email">
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Tel No</label>
                                                                <input type="text" class="form-control" name="tel_no" id="tel_no" value="{{ old('tel_no', isset($siteSetting->tel_no) ? $siteSetting->tel_no: '')}}" placeholder="Enter Telephone Number" parsley-trigger="change" required>
                                                            </div>
                                                            <span class="text-danger">{{ $errors->first('tel_no') }}</span>
                                                            <div class="form-group">
                                                                <label>Second Tel No</label>
                                                                <input type="text" class="form-control" name="tel_no_2" id="tel_no_2" value="{{ old('tel_no_2', isset($siteSetting->tel_no_2) ? $siteSetting->tel_no_2: '')}}" placeholder="Enter Second Telephone Nomber" >
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Mobile No</label>
                                                                <input type="text" class="form-control" name="mobile_no" id="mobile_no" value="{{ old('mobile_no', isset($siteSetting->mobile_no) ? $siteSetting->mobile_no: '')}}" placeholder="Enter Mobile No." >
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Second Mobile No</label>
                                                                <input type="text" class="form-control" name="mobile_no_2" id="mobile_no_2" value="{{ old('mobile_no_2', isset($siteSetting->mobile_no_2) ? $siteSetting->mobile_no_2: '')}}" placeholder="Enter Second Mobile No" >
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Fax</label>
                                                                <input type="text" class="form-control" name="fax" id="fax" value="{{ old('fax', isset($siteSetting->fax) ? $siteSetting->fax: '')}}" placeholder="Enter Fax No.">
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Address</label>
                                                                <input type="text" class="form-control" name="address" id="address" value="{{ old('address', isset($siteSetting->address) ? $siteSetting->address: '')}}" placeholder="Enter Address" parsley-trigger="change" required>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Company Opening Hours</label>
                                                                <input type="text" class="form-control" name="open_hours" id="open_hours" value="{{ old('open_hours', isset($siteSetting->open_hours) ? $siteSetting->open_hours: '')}}" placeholder="Enter Opening Hours">
                                                            </div>
                                                            <span class="text-danger">{{ $errors->first('address') }}</span>
                                                            <div class="form-group">
                                                                <label>Google Map Link</label>
                                                                <input type="text" class="form-control" name="address_2" id="address_2" value="{{ old('address_2', isset($siteSetting->address_2) ? $siteSetting->address_2: '')}}" placeholder="Enter Google Map Link ">
                                                            </div>
                                                            
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        </div>
                                                </div>
                                            </div>

                                            <div class="tab-pane fade" id="tab-payment" role="tabpanel" aria-labelledby="tab-payment-tab">
                                                <div class="row">
                                        <div class="col-sm-12">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h5>Payment Settings (Stripe)</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="alert alert-info" style="border-radius:8px;">
                                                        Stripe details are stored securely in your database &mdash; no <code>.env</code> changes are needed. Leave a secret field blank to keep the saved value.
                                                        Adding the webhook below lets Stripe confirm payments even if a customer closes their browser after paying.
                                                    </div>
                                                    @php
                                                        $stripeService = new \App\Services\Stripe\StripeService($siteSetting);
                                                        $stripeProblems = $stripeService->configurationProblems();
                                                        $stripeEnabled = $stripeService->enabled();
                                                        $stripeReady = $stripeService->configured();
                                                        $stripeWebhookSet = $stripeService->webhookSecret() !== '';
                                                    @endphp
                                                    @if($stripeReady)
                                                        <div class="alert alert-success" style="border-radius:8px;">
                                                            <strong>Connected:</strong> online payments are enabled in <strong>{{ strtoupper($stripeService->mode()) }}</strong> mode.
                                                            Deposit: {{ strtoupper($stripeService->currency()) }} {{ number_format($stripeService->depositAmount(), 2) }}.
                                                            @if($stripeWebhookSet)
                                                                Webhook signing secret configured.
                                                            @else
                                                                <strong>Webhook signing secret not set</strong> — add it so payments confirm even if the customer closes the browser.
                                                            @endif
                                                        </div>
                                                    @elseif($stripeEnabled)
                                                        <div class="alert alert-warning" style="border-radius:8px;">
                                                            <strong>Payments are enabled but not ready:</strong>
                                                            <ul class="mb-0 mt-1">
                                                                @foreach($stripeProblems as $problem)
                                                                    <li>{{ $problem }}</li>
                                                                @endforeach
                                                            </ul>
                                                            Customers will not see a payment option until these are fixed.
                                                        </div>
                                                    @else
                                                        <div class="alert alert-secondary" style="border-radius:8px;">
                                                            <strong>Online payments are disabled.</strong> Appointment booking works as normal without payment.
                                                            @if($stripeProblems)
                                                                <span class="d-block mt-1">To enable: {{ implode(' ', $stripeProblems) }}</span>
                                                            @endif
                                                        </div>
                                                    @endif
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label>Online Card Payments</label>
                                                                <select class="form-control" name="stripe_enabled">
                                                                    <option value="no" {{ old('stripe_enabled', $siteSetting->stripe_enabled ?? 'no') === 'yes' ? '' : 'selected' }}>Disabled</option>
                                                                    <option value="yes" {{ old('stripe_enabled', $siteSetting->stripe_enabled ?? 'no') === 'yes' ? 'selected' : '' }}>Enabled</option>
                                                                </select>
                                                                <small class="text-muted">Shows a secure deposit payment step after a booking is requested.</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label>Stripe Mode</label>
                                                                <select class="form-control" name="stripe_mode">
                                                                    <option value="test" {{ old('stripe_mode', $siteSetting->stripe_mode ?? 'test') === 'live' ? '' : 'selected' }}>Test</option>
                                                                    <option value="live" {{ old('stripe_mode', $siteSetting->stripe_mode ?? 'test') === 'live' ? 'selected' : '' }}>Live</option>
                                                                </select>
                                                                <small class="text-muted">Use matching test or live API keys.</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label>Currency</label>
                                                                @php
                                                                    $stripeCurrency = strtolower(old('stripe_currency', $siteSetting->stripe_currency ?? 'aud'));
                                                                    $stripeCurrencies = ['aud' => 'AUD - Australian Dollar', 'nzd' => 'NZD - New Zealand Dollar', 'usd' => 'USD - US Dollar', 'gbp' => 'GBP - British Pound', 'eur' => 'EUR - Euro', 'cad' => 'CAD - Canadian Dollar', 'sgd' => 'SGD - Singapore Dollar', 'inr' => 'INR - Indian Rupee', 'aed' => 'AED - UAE Dirham', 'jpy' => 'JPY - Japanese Yen'];
                                                                @endphp
                                                                <select class="form-control" name="stripe_currency">
                                                                    @foreach($stripeCurrencies as $code => $label)
                                                                        <option value="{{ $code }}" {{ $stripeCurrency === $code ? 'selected' : '' }}>{{ $label }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>Publishable Key</label>
                                                                <input type="text" class="form-control" name="stripe_publishable_key" value="{{ old('stripe_publishable_key', $siteSetting->stripe_publishable_key ?? '') }}" placeholder="pk_live_... or pk_test_..." autocomplete="off">
                                                                <small class="text-muted">Safe to use in the browser. Starts with <code>pk_</code>.</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>
                                                                    Secret Key
                                                                    @if(!empty($siteSetting->stripe_secret_key))
                                                                        <span class="badge badge-success">Configured</span>
                                                                    @else
                                                                        <span class="badge badge-secondary">Not set</span>
                                                                    @endif
                                                                </label>
                                                                <input type="password" class="form-control" name="stripe_secret_key" value="" placeholder="{{ !empty($siteSetting->stripe_secret_key) ? 'Leave blank to keep the saved key' : 'sk_live_... or sk_test_...' }}" autocomplete="new-password">
                                                                <small class="text-muted">Never shown again. Starts with <code>sk_</code>.</small>
                                                                @if(!empty($siteSetting->stripe_secret_key))
                                                                    <div class="custom-control custom-checkbox mt-2">
                                                                        <input type="checkbox" class="custom-control-input" id="clear_stripe_secret" name="clear_stripe_secret" value="1">
                                                                        <label class="custom-control-label" for="clear_stripe_secret">Remove the saved secret key</label>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>
                                                                    Webhook Signing Secret
                                                                    @if(!empty($siteSetting->stripe_webhook_secret))
                                                                        <span class="badge badge-success">Configured</span>
                                                                    @else
                                                                        <span class="badge badge-secondary">Recommended</span>
                                                                    @endif
                                                                </label>
                                                                <input type="password" class="form-control" name="stripe_webhook_secret" value="" placeholder="{{ !empty($siteSetting->stripe_webhook_secret) ? 'Leave blank to keep the saved secret' : 'whsec_...' }}" autocomplete="new-password">
                                                                @if(!empty($siteSetting->stripe_webhook_secret))
                                                                    <div class="custom-control custom-checkbox mt-2">
                                                                        <input type="checkbox" class="custom-control-input" id="clear_stripe_webhook_secret" name="clear_stripe_webhook_secret" value="1">
                                                                        <label class="custom-control-label" for="clear_stripe_webhook_secret">Remove the saved webhook secret</label>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group">
                                                                <label>Deposit Amount</label>
                                                                <input type="number" class="form-control" name="stripe_deposit_amount" min="0" step="0.01" value="{{ old('stripe_deposit_amount', $siteSetting->stripe_deposit_amount ?? '0.00') }}" placeholder="20.00">
                                                                <small class="text-muted">Minimum charge is 0.50.</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group">
                                                                <label>Payment Description</label>
                                                                <input type="text" class="form-control" name="stripe_description" value="{{ old('stripe_description', $siteSetting->stripe_description ?? '') }}" placeholder="Appointment deposit">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <button type="button" class="btn btn-outline-primary" id="stripe-test-connection">
                                                            <i class="fas fa-plug"></i> Test Stripe Connection
                                                        </button>
                                                        <small class="text-muted d-block mt-1">Checks the secret key (typed above, or the saved one) against Stripe. No charge is made.</small>
                                                        <div id="stripe-test-result" class="alert mt-2 mb-0" style="display:none;" role="alert"></div>
                                                    </div>
                                                    <div class="form-group mb-1">
                                                        <label>Webhook Endpoint</label>
                                                        <input type="text" class="form-control" value="{{ request()->getSchemeAndHttpHost() }}/appointment/payment/webhook" readonly onclick="this.select()">
                                                        <small class="text-muted">
                                                            Add this URL in Stripe Dashboard &rarr; Developers &rarr; Webhooks, then paste the signing secret above. Enable
                                                            <code>payment_intent.succeeded</code>, <code>payment_intent.payment_failed</code> and <code>payment_intent.canceled</code>.
                                                        </small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                                </div>
                                            </div>

                                            <div class="tab-pane fade" id="tab-email" role="tabpanel" aria-labelledby="tab-email-tab">
                                                <div class="row">
                                                    <div class="col-sm-12">
                                                        <div class="card">
                                                            <div class="card-header">
                                                                <h5>Email Settings</h5>
                                                                <small class="text-muted d-block mt-1">Manage email accounts, routing, templates and delivery logs — no .env editing needed.</small>
                                                            </div>
                                                            <div class="card-body">
                                                                @php
                                                                    $emailAccountCount = 0;
                                                                    $emailDefaultAccount = null;
                                                                    $emailTemplateCount = 0;
                                                                    $emailFailedCount = 0;
                                                                    try {
                                                                        if (\Illuminate\Support\Facades\Schema::hasTable('email_accounts')) {
                                                                            $emailAccountCount = \App\Models\Model\SuperAdmin\Email\EmailAccount::count();
                                                                            $emailDefaultAccount = \App\Models\Model\SuperAdmin\Email\EmailAccount::where('is_default', 1)->where('status', 'active')->first();
                                                                        }
                                                                        if (\Illuminate\Support\Facades\Schema::hasTable('email_templates')) {
                                                                            $emailTemplateCount = \App\Models\Model\SuperAdmin\Email\EmailTemplate::count();
                                                                        }
                                                                        if (\Illuminate\Support\Facades\Schema::hasTable('email_logs')) {
                                                                            $emailFailedCount = \App\Models\Model\SuperAdmin\Email\EmailLog::where('status', 'failed')->count();
                                                                        }
                                                                    } catch (\Throwable $e) {
                                                                    }
                                                                @endphp
                                                                <div class="alert alert-info" style="border-radius:8px;">
                                                                    SMTP passwords are stored <strong>encrypted</strong> in the database and are never shown again.
                                                                    Until an account is configured here, emails keep using the existing <code>.env</code> mail settings as a fallback.
                                                                </div>
                                                                <div class="row mb-3">
                                                                    <div class="col-md-6 mb-3">
                                                                        <a href="{{ route('email-account.index') }}" class="btn btn-outline-primary btn-block text-left" style="white-space:normal;">
                                                                            <i class="fas fa-envelope mr-2"></i> Email Accounts
                                                                            <span class="badge badge-primary float-right">{{ $emailAccountCount }}</span>
                                                                            <div><small class="text-muted">
                                                                                @if($emailDefaultAccount)
                                                                                    Default sender: {{ $emailDefaultAccount->email_address }}
                                                                                @elseif($emailAccountCount === 0)
                                                                                    No account yet — emails use .env settings.
                                                                                @else
                                                                                    No active default account set.
                                                                                @endif
                                                                            </small></div>
                                                                        </a>
                                                                    </div>
                                                                    <div class="col-md-6 mb-3">
                                                                        <a href="{{ route('email-routing.index') }}" class="btn btn-outline-primary btn-block text-left" style="white-space:normal;">
                                                                            <i class="fas fa-share-alt mr-2"></i> Service Routing
                                                                            <div><small class="text-muted">Choose which account sends bookings, contact, marketing, payments and more.</small></div>
                                                                        </a>
                                                                    </div>
                                                                    <div class="col-md-6 mb-3">
                                                                        <a href="{{ route('email-template.index') }}" class="btn btn-outline-primary btn-block text-left" style="white-space:normal;">
                                                                            <i class="fas fa-file-alt mr-2"></i> Email Templates
                                                                            <span class="badge badge-primary float-right">{{ $emailTemplateCount }}</span>
                                                                            <div><small class="text-muted">Subjects and bodies with dynamic variables like &#123;&#123;name&#125;&#125;.</small></div>
                                                                        </a>
                                                                    </div>
                                                                    <div class="col-md-6 mb-3">
                                                                        <a href="{{ route('email-log.index') }}" class="btn btn-outline-primary btn-block text-left" style="white-space:normal;">
                                                                            <i class="fas fa-history mr-2"></i> Email Logs
                                                                            @if($emailFailedCount > 0)
                                                                                <span class="badge badge-danger float-right">{{ $emailFailedCount }} failed</span>
                                                                            @endif
                                                                            <div><small class="text-muted">Delivery history, failure reasons and one-click retry.</small></div>
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                                <small class="text-muted">This tab is part of Site Settings; account passwords are managed on the Email Accounts pages linked above.</small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="tab-pane fade" id="tab-social" role="tabpanel" aria-labelledby="tab-social-tab">
                                                <div class="row">
                                        <div class="col-sm-12">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h5>Social Links</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label>Facebook</label>
                                                                <input type="text" class="form-control" name="facebook" id="facebook" value="{{ old('facebook', isset($siteSetting->facebook) ? $siteSetting->facebook: '')}}" placeholder="Enter Facebook Link">
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Instagram</label>
                                                                <input type="text" class="form-control" name="instagram" id="instagram" value="{{ old('instagram', isset($siteSetting->instagram) ? $siteSetting->instagram: '')}}" placeholder="Enter Instagram Link">
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Twitter</label>
                                                                <input type="text" class="form-control" name="twitter" id="twitter" value="{{ old('twitter', isset($siteSetting->twitter) ? $siteSetting->twitter: '')}}" placeholder="Enter Twitter Link">
                                                            </div>

                                                            <div class="form-group">
                                                                <label>Skype</label>
                                                                <input type="text" class="form-control" name="skype" id="skype" value="{{ old('skype', isset($siteSetting->skype) ? $siteSetting->skype: '')}}" placeholder="Enter Skype Link">
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Youtube Channel</label>
                                                                <input type="text" class="form-control" name="youtube" id="youtube" value="{{ old('youtube', isset($siteSetting->youtube) ? $siteSetting->youtube: '')}}" placeholder="Enter Youtube Link">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-sm-12">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h5>Footer</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label>Footer Title</label>
                                                                <input type="text" class="form-control" name="footer_title" id="footer_title" value="{{ old('facebook', isset($siteSetting->footer_title) ? $siteSetting->footer_title: '')}}" placeholder="Enter Footer Title">
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Footer Content</label>
                                                                <textarea name="footer_content" id="" rows="8" class="form-control ckeditor" placeholder="Enter Footer content here." parsley-trigger="change">{{ old('footer_content', isset($siteSetting->footer_content) ? $siteSetting->footer_content: '')}}</textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h5>Subscribe</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label>Subscriber Title</label>
                                                                <input type="text" class="form-control" name="subscribe_title" id="subscribe_title" value="{{ old('subscribe_title', isset($siteSetting->subscribe_title) ? $siteSetting->subscribe_title: '')}}" placeholder="Enter Subscribe Title">
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Subscribe Content</label>
                                                                <textarea name="subscribe_content" id="" rows="8" class="form-control ckeditor" placeholder="Enter Footer content here." parsley-trigger="change">{{ old('subscribe_content', isset($siteSetting->subscribe_content) ? $siteSetting->subscribe_content: '')}}</textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h5>Contact Us</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label>Contact Us Title</label>
                                                                <input type="text" class="form-control" name="contact_title" id="contact_title" value="{{ old('contact_title', isset($siteSetting->contact_title) ? $siteSetting->contact_title: '')}}" placeholder="Enter Contact Page Title">
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Contact Us Content</label>
                                                                <textarea name="contact_content" id="" rows="8" class="form-control ckeditor" placeholder="Enter Footer content here." parsley-trigger="change">{{ old('contact_content', isset($siteSetting->contact_content) ? $siteSetting->contact_content: '')}}</textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <!-- [ form-element ] start -->
                                                </div>
                                            </div>

                                            <div class="tab-pane fade" id="tab-seo" role="tabpanel" aria-labelledby="tab-seo-tab">
                                                <div class="row">
                                        <div class="col-sm-12">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h5>SEO</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label>Seo Title</label>
                                                                <input type="text" class="form-control" name="seo_title" id="seo_title" value="{{ old('seo_title', isset($siteSetting->seo_title) ? $siteSetting->seo_title: '')}}" placeholder="Enter SEO Title" parsley-trigger="change">
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Seo Keywords</label>
                                                                <input type="text" id="tags" class="tagsinput form-control" name="seo_keywords" value="{{ old('seo_keywords', isset($siteSetting->seo_keywords) ? $siteSetting->seo_keywords: '')}}" placeholder="Enter SEO Keywords" parsley-trigger="change">
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="content">Description</label>
                                                                <textarea name="seo_description" id="seo_description" rows="8" class="form-control" placeholder="Enter SEO Description.">{{ old('seo_description', isset($siteSetting->seo_description) ? $siteSetting->seo_description: '')}}</textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                                </div>
                                            </div>

                                            <div class="tab-pane fade" id="tab-media" role="tabpanel" aria-labelledby="tab-media-tab">
                                                <div class="row">
                                        <div class="col-sm-12">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h5>Upload Images</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="@if(isset($siteSetting->header_logo))col-md-8 @else col-md-12 @endif"><div class="form-group">
                                                                <label>Logo Image</label>
                                                                <div class="custom-file">
                                                                    <input type="file" class="custom-file-input" id="image" name="header_logo" value="{{ old('header_logo', isset($siteSetting->header_logo) ? $siteSetting->header_logo: '')}}">
                                                                    <label class="custom-file-label" for="image">Choose file...</label>
                                                                    <div class="invalid-feedback">Example invalid custom file feedback</div>
                                                                </div>
                                                                <span class="text-danger">{{ $errors->first('header_logo') }}</span>
                                                            </div></div>
                                                        @if(isset($siteSetting->header_logo))
                                                            <div class="col-md-4">
                                                                <div class="image-trap">
                                                                    <div class="custom-control custom-checkbox select-1">
                                                                        <input type="checkbox" class="custom-control-input" id="customCheck"  name="delete_image" value="delete_image">
                                                                        <label class="custom-control-label" for="customCheck" title="Check for delete this image"></label>
                                                                    </div>
                                                                    <a href="{{asset('uploads/Settings/thumbnail/'.$siteSetting->header_logo)}}" data-toggle="lightbox" data-gallery="multiimages" data-title="" class=" img-responsive">
                                                                        <img class="img-thumbnail image_list"  src="{{asset('uploads/Settings/thumbnail/'.$siteSetting->header_logo)}}" alt="activity-user">
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div class="row">
                                                        <div class="@if(isset($siteSetting->fav_icon))col-md-8 @else col-md-12 @endif"><div class="form-group">
                                                                <label>FavIcon Image</label>
                                                                <div class="custom-file">
                                                                    <input type="file" class="custom-file-input" id="fav_icon" name="fav_icon" value="{{ old('fav_icon', isset($siteSetting->fav_icon) ? $siteSetting->fav_icon: '')}}">
                                                                    <label class="custom-file-label" for="image">Choose file...</label>
                                                                    <div class="invalid-feedback">Example invalid custom file feedback</div>
                                                                </div>
                                                                <span class="text-danger">{{ $errors->first('fav_icon') }}</span>
                                                            </div></div>
                                                        @if(isset($siteSetting->fav_icon))
                                                            <div class="col-md-4">
                                                                <div class="image-trap">
                                                                    <div class="custom-control custom-checkbox select-1">
                                                                        <input type="checkbox" class="custom-control-input" id="customCheck"  name="delete_image_2" value="delete_image_2">
                                                                        <label class="custom-control-label" for="customCheck" title="Check for delete this image"></label>
                                                                    </div>
                                                                    <a href="{{asset('uploads/Settings/thumbnail/'.$siteSetting->fav_icon)}}" data-toggle="lightbox" data-gallery="multiimages" data-title="" class=" img-responsive">
                                                                        <img class="img-thumbnail image_list"  src="{{asset('uploads/Settings/thumbnail/'.$siteSetting->fav_icon)}}" alt="activity-user">
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div class="form-group">
                                                                <label>Cetificate Title</label>
                                                                <input type="text" class="form-control" name="cert_title" id="cert_title" value="{{ old('cert_title', isset($siteSetting->cert_title) ? $siteSetting->cert_title: '')}}" placeholder="Enter Certification Title" parsley-trigger="change">
                                                            </div>
                                                    <div class="row">
                                                                <div class="@if(isset($siteSetting->image))col-md-8 @else col-md-12 @endif"><div class="form-group">
                                                                        <label>Certified Image</label>
                                                                        <div class="custom-file">
                                                                            <input type="file" class="custom-file-input" id="image" name="image" value="{{ old('image', isset($siteSetting->image) ? $siteSetting->image: '')}}" @if(!isset($siteSetting->image))required @endif>
                                                                            <label class="custom-file-label" for="image">Choose file...</label>
                                                                            <div class="invalid-feedback">Example invalid custom file feedback</div>
                                                                        </div>
                                                                        <span class="text-danger">{{ $errors->first('image') }}</span>
                                                                    </div></div>
                                                                @if(isset($siteSetting->image))
                                                                    <div class="col-md-4">
                                                                        <div class="image-trap">
                                                                            <a href="{{asset('uploads/Settings/thumbnail/'.$siteSetting->image)}}" data-toggle="lightbox" data-gallery="multiimages" data-title="" class=" img-responsive">
                                                                                <img class="img-thumbnail image_list"  src="{{asset('uploads/Settings/thumbnail/'.$siteSetting->image)}}" alt="activity-user">
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-sm-12">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h5>Upload Brochure</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="@if(isset($siteSetting->brochure))col-md-8 @else col-md-12 @endif"><div class="form-group">
                                                                <label>Brochure File</label>
                                                                <div class="custom-file">
                                                                    <input type="file" class="custom-file-input" id="image" name="brochure" value="{{ old('brochure', isset($siteSetting->brochure) ? $siteSetting->brochure: '')}}">
                                                                    <label class="custom-file-label" for="image">Choose file...</label>
                                                                    <div class="invalid-feedback">Example invalid custom file feedback</div>
                                                                </div>
                                                                <span class="text-danger">{{ $errors->first('brochure') }}</span>
                                                            </div></div>
                                                        @if(isset($siteSetting->brochure))
                                                            <div class="col-md-4">
                                                                <div class="image-trap">
                                                                    <div class="custom-control custom-checkbox select-1">
                                                                        <input type="checkbox" class="custom-control-input" id="customCheck"  name="delete_img" value="delete_img">
                                                                        <label class="custom-control-label" for="customCheck" title="Check for delete this image"></label>
                                                                    </div>
                                                                    <a href="{{asset('uploads/Settings/thumbnail/'.$siteSetting->brochure)}}" data-toggle="lightbox" data-gallery="multiimages" data-title="" class=" img-responsive">
                                                                        <img class="img-thumbnail image_list"  src="{{asset('uploads/Settings/thumbnail/'.$siteSetting->brochure)}}" alt="activity-user">
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h5>Action</h5>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <button type="submit" class="btn btn-primary">Save Settings</button>
                                                        <a href="{{ route('superadmin.dashboard') }}" class="btn btn-outline-secondary">Cancel</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- [ Main Content ] end -->
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop
@section('page-specific-scripts')
<script>
(function () {
    var tabMap = {
        'tab-payment': ['stripe_enabled', 'stripe_mode', 'stripe_publishable_key', 'stripe_secret_key', 'stripe_webhook_secret', 'stripe_currency', 'stripe_deposit_amount', 'stripe_description'],
        'tab-social': ['facebook', 'instagram', 'twitter', 'skype', 'youtube', 'footer_title', 'footer_content', 'subscribe_title', 'subscribe_content', 'contact_title', 'contact_content'],
        'tab-seo': ['seo_title', 'seo_keywords', 'seo_description'],
        'tab-media': ['image', 'header_logo', 'fav_icon', 'brochure']
    };

    var errorFields = @json($errors->keys());
    if (!errorFields || !errorFields.length) {
        return;
    }

    var target = null;
    Object.keys(tabMap).some(function (tabId) {
        var matched = tabMap[tabId].some(function (field) {
            return errorFields.indexOf(field) !== -1;
        });
        if (matched) {
            target = tabId;
            return true;
        }
        return false;
    });

    if (target && window.jQuery) {
        jQuery('#siteSettingTabs a[href="#' + target + '"]').tab('show');
    }
})();
</script>
<script>
(function () {
    var button = document.getElementById('stripe-test-connection');
    var result = document.getElementById('stripe-test-result');
    if (!button || !result) return;

    function showResult(ok, message) {
        result.style.display = 'block';
        result.className = 'alert mt-2 mb-0 ' + (ok ? 'alert-success' : 'alert-danger');
        result.textContent = message;
    }

    button.addEventListener('click', async function () {
        var form = button.closest('form');
        var tokenInput = form ? form.querySelector('input[name="_token"]') : null;
        var secretInput = form ? form.querySelector('input[name="stripe_secret_key"]') : null;
        var modeInput = form ? form.querySelector('select[name="stripe_mode"]') : null;
        var publishableInput = form ? form.querySelector('input[name="stripe_publishable_key"]') : null;

        button.disabled = true;
        showResult(true, 'Testing connection to Stripe…');
        result.className = 'alert mt-2 mb-0 alert-info';

        try {
            var response = await fetch(@json(route('site-setting.stripe.test')), {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': tokenInput ? tokenInput.value : ''
                },
                body: JSON.stringify({
                    stripe_secret_key: secretInput ? secretInput.value : '',
                    stripe_mode: modeInput ? modeInput.value : 'test',
                    stripe_publishable_key: publishableInput ? publishableInput.value : ''
                })
            });
            var data = await response.json().catch(function () { return {}; });
            showResult(!!data.ok, data.message || 'Stripe did not respond. Please try again.');
        } catch (error) {
            showResult(false, 'Could not test the connection. Please try again.');
        } finally {
            button.disabled = false;
        }
    });
})();
</script>
@stop
