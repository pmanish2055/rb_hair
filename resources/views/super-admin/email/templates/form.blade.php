<div class="main-body">
    <div class="page-wrapper">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Template Details</h5>
                        <small class="text-muted d-block mt-1">Use variables like <code>&#123;&#123;name&#125;&#125;</code> in the subject and body — they are replaced with real values when the email is sent.</small>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Email Service</label>
                            @if(isset($template))
                                <input type="hidden" name="service_key" value="{{ $template->service_key }}">
                                <input type="text" class="form-control" value="{{ $template->service_label }}" readonly>
                            @else
                                <select class="form-control" id="service_key" name="service_key" required>
                                    <option value="">Select a service...</option>
                                    @foreach($services as $value => $label)
                                        <option value="{{ $value }}" {{ old('service_key') == $value ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            @endif
                            <span class="text-danger">{{ $errors->first('service_key') }}</span>
                        </div>

                        <div class="alert alert-light border" id="template-variables-box">
                            <strong>Available variables:</strong>
                            <div id="template-variables-list" class="mt-1"><span class="text-muted">Select a service to see its variables.</span></div>
                        </div>

                        <div class="form-group">
                            <label>Email Subject <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="subject" id="subject" value="{{ old('subject', isset($template->subject) ? $template->subject : '') }}" placeholder="e.g. Appointment Request Received - @{{name}}" required>
                            <span class="text-danger">{{ $errors->first('subject') }}</span>
                        </div>

                        <div class="form-group">
                            <label>Email Body (HTML allowed) <span class="text-danger">*</span></label>
                            <textarea name="body" id="body" rows="12" class="form-control" style="font-family:monospace;" placeholder="Write the email body here. Use @{{name}}, @{{booking_date}} etc. as placeholders..." required>{{ old('body', isset($template->body) ? $template->body : '') }}</textarea>
                            <small class="form-text text-muted">Plain-text bodies are converted to readable HTML automatically. HTML bodies are sent as-is.</small>
                            <span class="text-danger">{{ $errors->first('body') }}</span>
                        </div>

                        <div class="custom-control custom-checkbox mb-3">
                            <input type="checkbox" class="custom-control-input" id="is_enabled" name="is_enabled" value="1" {{ old('is_enabled', isset($template->is_enabled) ? $template->is_enabled : 0) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="is_enabled">Enable this template (replaces the standard email for this service)</label>
                        </div>

                        <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"></i> Submit</button>
                        <a href="{{ route('email-template.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    var servicesConfig = @json(config('email_services.services', []));
    var currentService = @json(isset($template) ? $template->service_key : old('service_key'));

    function renderVariables(serviceKey) {
        var list = document.getElementById('template-variables-list');
        if (!list) return;
        var service = servicesConfig[serviceKey];
        if (!service || !service.variables || !service.variables.length) {
            list.innerHTML = '<span class="text-muted">Select a service to see its variables.</span>';
            return;
        }
        list.innerHTML = service.variables.map(function (name) {
            return '<code class="mr-2" style="display:inline-block;margin:2px 4px 2px 0;">{{' + name + '}}</code>';
        }).join('');
    }

    document.addEventListener('DOMContentLoaded', function () {
        var select = document.getElementById('service_key');
        renderVariables((select && select.value) || currentService);
        if (select) {
            select.addEventListener('change', function () { renderVariables(select.value); });
        }
    });
})();
</script>
