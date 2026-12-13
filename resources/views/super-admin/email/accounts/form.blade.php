<div class="main-body">
    <div class="page-wrapper">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Email Account Details</h5>
                        <small class="text-muted d-block mt-1">The SMTP password is encrypted in the database and is never shown on the website or in API responses.</small>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Account Label <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="label" id="label" value="{{ old('label', isset($account->label) ? $account->label : '') }}" placeholder="e.g. Main Salon Gmail SMTP" required>
                                    <span class="text-danger">{{ $errors->first('label') }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Email Address (From) <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" name="email_address" id="email_address" value="{{ old('email_address', isset($account->email_address) ? $account->email_address : '') }}" placeholder="info@yourdomain.com" required>
                                    <span class="text-danger">{{ $errors->first('email_address') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Sender Name <span class="text-muted">(optional)</span></label>
                                    <input type="text" class="form-control" name="sender_name" id="sender_name" value="{{ old('sender_name', isset($account->sender_name) ? $account->sender_name : '') }}" placeholder="e.g. RB Hair &amp; Beauty Lounge">
                                    <span class="text-danger">{{ $errors->first('sender_name') }}</span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>SMTP Host <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="smtp_host" id="smtp_host" value="{{ old('smtp_host', isset($account->smtp_host) ? $account->smtp_host : '') }}" placeholder="smtp.gmail.com" required>
                                    <span class="text-danger">{{ $errors->first('smtp_host') }}</span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>SMTP Port <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" name="smtp_port" id="smtp_port" min="1" max="65535" value="{{ old('smtp_port', isset($account->smtp_port) ? $account->smtp_port : '587') }}" required>
                                    <span class="text-danger">{{ $errors->first('smtp_port') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>SMTP Username</label>
                                    <input type="text" class="form-control" name="smtp_username" id="smtp_username" value="{{ old('smtp_username', isset($account->smtp_username) ? $account->smtp_username : '') }}" placeholder="Usually your email address" autocomplete="username">
                                    <span class="text-danger">{{ $errors->first('smtp_username') }}</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>
                                        SMTP Password
                                        @if(isset($account) && !empty($account->smtp_password))
                                            <span class="badge badge-success">Configured</span>
                                        @endif
                                    </label>
                                    <input type="password" class="form-control" name="smtp_password" id="smtp_password" value="" placeholder="{{ isset($account) && !empty($account->smtp_password) ? 'Leave blank to keep the saved password' : 'Enter SMTP password / app password' }}" autocomplete="new-password">
                                    <small class="form-text text-muted">Never displayed after saving. {{ isset($account) && !empty($account->smtp_password) ? 'Leave blank to keep the current password.' : '' }}</small>
                                    <span class="text-danger">{{ $errors->first('smtp_password') }}</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="encryption">Encryption</label>
                                    <select class="form-control" id="encryption" name="encryption" required>
                                        @foreach(\App\Models\Model\SuperAdmin\Email\EmailAccount::encryptionOptions() as $value => $label)
                                            <option value="{{ $value }}" {{ old('encryption', isset($account->encryption) ? $account->encryption : 'tls') == $value ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <span class="text-danger">{{ $errors->first('encryption') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select class="form-control" id="status" name="status" required>
                                        <option value="active" {{ old('status', isset($account->status) ? $account->status : 'active') == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="in_active" {{ old('status', isset($account->status) ? $account->status : '') == 'in_active' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    <span class="text-danger">{{ $errors->first('status') }}</span>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label class="d-block">Default Account</label>
                                    <div class="custom-control custom-checkbox mt-2">
                                        <input type="checkbox" class="custom-control-input" id="is_default" name="is_default" value="1" {{ old('is_default', isset($account->is_default) ? $account->is_default : 0) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="is_default">Use as the default sender for services without their own routing</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"></i> Submit</button>
                        @if(isset($account))
                            <a href="{{ route('email-account.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
