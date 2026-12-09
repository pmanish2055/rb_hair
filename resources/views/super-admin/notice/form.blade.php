<div class="main-body">
    <div class="page-wrapper">
        <div class="row">
            <div class="col-sm-8">
                <div class="card">
                    <div class="card-header">
                        <h5>Notice Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Notice Text</label>
                            <input type="text" class="form-control" name="title" id="title" value="{{ old('title', isset($notice->title) ? $notice->title : '') }}" placeholder="e.g. Now open 7 days — book your appointment today!" required>
                            <small class="form-text text-muted">This text appears in the ribbon above the website navigation bar.</small>
                            <span class="text-danger">{{ $errors->first('title') }}</span>
                        </div>

                        <div class="form-group">
                            <label>Link (optional)</label>
                            <input type="url" class="form-control" name="link" id="link" value="{{ old('link', isset($notice->link) ? $notice->link : '') }}" placeholder="https://...">
                            <small class="form-text text-muted">Optional. If added, the notice text becomes clickable.</small>
                            <span class="text-danger">{{ $errors->first('link') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Publish Settings</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select class="form-control" id="status" name="status" required>
                                <option value="active" {{ old('status', isset($notice->status) ? $notice->status : 'active') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="in_active" {{ old('status', isset($notice->status) ? $notice->status : '') == 'in_active' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            <small class="form-text text-muted">Only active notices will show on the website.</small>
                            <span class="text-danger">{{ $errors->first('status') }}</span>
                        </div>
                        <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"></i> Submit</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
