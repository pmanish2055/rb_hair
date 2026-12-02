<div class="main-body">
    <div class="page-wrapper">
        <div class="row">
            <div class="col-md-5">
                <div class="card">
                    <div class="card-header"><h5>Role Details</h5></div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Role Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', isset($role->name) ? $role->name : '') }}" required>
                            <span class="text-danger">{{ $errors->first('name') }}</span>
                        </div>
                        <div class="form-group">
                            <label>Slug</label>
                            <input type="text" name="slug" class="form-control" value="{{ old('slug', isset($role->slug) ? $role->slug : '') }}" {{ isset($role) && $role->slug === 'superadmin' ? 'readonly' : '' }} placeholder="auto-from-name">
                            <span class="text-danger">{{ $errors->first('slug') }}</span>
                        </div>
                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" class="form-control" rows="3">{{ old('description', isset($role->description) ? $role->description : '') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5>Permissions</h5>
                        @if(!isset($role) || $role->slug !== 'superadmin')
                        <label class="mb-0" style="font-size:13px;font-weight:600;cursor:pointer;">
                            <input type="checkbox" id="perm-select-all"> Select All
                        </label>
                        @endif
                    </div>
                    <div class="card-body" style="max-height:70vh;overflow:auto;">
                        @foreach($permissions as $group => $perms)
                        <div class="mb-3 pb-3" style="border-bottom:1px solid #eef2f7;">
                            <div style="font-weight:700;color:#334155;margin-bottom:8px;font-size:13px;">{{ $group }}</div>
                            <div class="row">
                                @foreach($perms as $perm)
                                <div class="col-md-6 mb-1">
                                    <label style="font-size:13px;color:#475569;cursor:pointer;display:flex;gap:8px;align-items:flex-start;">
                                        <input type="checkbox" class="perm-check" name="permissions[]" value="{{ $perm->id }}"
                                            {{ (isset($selected) && in_array($perm->id, $selected)) || (isset($role) && $role->slug === 'superadmin') ? 'checked' : '' }}
                                            {{ isset($role) && $role->slug === 'superadmin' ? 'disabled' : '' }}>
                                        <span>{{ $perm->name }}</span>
                                    </label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                        @if(isset($role) && $role->slug === 'superadmin')
                            <div class="text-muted" style="font-size:13px;">Super Admin has all permissions by default.</div>
                            @foreach($permissions->flatten() as $perm)
                                <input type="hidden" name="permissions[]" value="{{ $perm->id }}">
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
  var all = document.getElementById('perm-select-all');
  if (!all) return;
  var boxes = document.querySelectorAll('.perm-check:not([disabled])');
  all.addEventListener('change', function(){ boxes.forEach(function(b){ b.checked = all.checked; }); });
});
</script>
