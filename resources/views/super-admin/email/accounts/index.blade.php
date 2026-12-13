@extends('layouts.super-admin.layouts')
@section('content')
    <section class="pcoded-main-container">
        <div class="pcoded-wrapper">
            <div class="pcoded-content">
                <div class="pcoded-inner-content">
                    <div class="page-header">
                        <div class="page-block">
                            <div class="row align-items-center">
                                <div class="col-md-12">
                                    <div class="page-header-title">
                                        <h5 class="m-b-10">Email Accounts</h5>
                                    </div>
                                    <ul class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{route('superadmin.dashboard')}}"><i class="feather icon-home"></i></a></li>
                                        <li class="breadcrumb-item"><a href="{{route('site-setting.edit',1)}}">Site Settings</a></li>
                                        <li class="breadcrumb-item"><a href="javascript:">Email Settings</a></li>
                                        <li class="breadcrumb-item active">Email Accounts</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="main-body">
                        <div class="page-wrapper">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>Email Accounts</h5>
                                            <small class="text-muted d-block mt-1">SMTP passwords are encrypted in the database and never displayed. The first active default account is used when a service has no specific routing.</small>
                                        </div>
                                        <div class="button-card text-right">
                                            <a href="{{route('email-routing.index')}}" class="btn btn-outline-primary"><i class="fas fa-share-alt"></i> Service Routing</a>
                                            <a href="{{route('email-template.index')}}" class="btn btn-outline-primary"><i class="fas fa-file-alt"></i> Templates</a>
                                            <a href="{{route('email-log.index')}}" class="btn btn-outline-primary"><i class="fas fa-history"></i> Logs</a>
                                            <a href="{{route('email-account.create')}}"><button type="button" class="btn btn-success"><i class="fas fa-plus"></i> Add Account</button></a>
                                        </div>
                                        <div class="card-block">
                                            <div class="table-responsive">
                                                <table class="table table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>S.N.</th>
                                                            <th>Account</th>
                                                            <th>SMTP Server</th>
                                                            <th>Encryption</th>
                                                            <th>Status</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    @forelse($accounts as $k=>$account)
                                                    <tr>
                                                        <td>{{ ($accounts->currentPage() - 1) * $accounts->perPage() + $k + 1 }}</td>
                                                        <td>
                                                            <h6 class="mb-1">{{ $account->label }}
                                                                @if($account->is_default)<span class="badge badge-success">Default</span>@endif
                                                            </h6>
                                                            <small class="text-muted">{{ $account->email_address }}</small>
                                                            @if($account->sender_name)<div><small class="text-muted">Sender: {{ $account->sender_name }}</small></div>@endif
                                                            <div><small class="text-muted"><i class="fas fa-lock"></i> Password {{ !empty($account->smtp_password) ? 'configured' : 'not set' }}</small></div>
                                                        </td>
                                                        <td>
                                                            <div>{{ $account->smtp_host }}:{{ $account->smtp_port }}</div>
                                                            @if($account->smtp_username)<small class="text-muted">{{ $account->smtp_username }}</small>@endif
                                                        </td>
                                                        <td><span class="label theme-bg2 text-white f-12">{{ strtoupper($account->encryption) }}</span></td>
                                                        <td>@if($account->status=='active')<a href="#!" class="label theme-bg text-white f-12">Active</a>@else<a href="#!" class="label theme-bg2 text-white f-12">Inactive</a>@endif</td>
                                                        <td style="white-space:nowrap;">
                                                            <form id="test-email-form-{{ $account->id }}" method="post" action="{{ route('email-account.test', $account->id) }}" style="display:inline;">
                                                                {!! csrf_field() !!}
                                                                <input type="hidden" name="recipient" id="test-recipient-{{ $account->id }}" value="{{ $account->email_address }}">
                                                            </form>
                                                            <button type="button" class="btn btn-sm btn-info" title="Send test email" onclick="sendTestEmail({{ $account->id }})"><i class="fas fa-paper-plane"></i> Test</button>
                                                            <a href="{{route('email-account.edit',$account->id)}}" class="btn btn-sm btn-primary" title="Edit"><i class="fas fa-edit"></i></a>
                                                            <button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#deleteAccountModal-{{$k}}" title="Delete"><i class="fas fa-trash"></i></button>
                                                            <div class="modal fade" id="deleteAccountModal-{{$k}}" tabindex="-1" role="dialog">
                                                                <div class="modal-dialog" role="document">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h4 class="modal-title" id="defaultModalLabel">Confirm Delete</h4>
                                                                        </div>
                                                                        <div class="modal-body">Are you sure you want to delete the email account <b>{{ $account->label }} ({{ $account->email_address }})</b>? Services routed to it will fall back to the default account.</div>
                                                                        <div class="modal-footer">
                                                                            <a href="{{route('email-account.destroy',$account->id)}}" class="btn btn-danger">Delete</a>
                                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    @empty
                                                    <tr><td colspan="6" class="text-center text-muted">No email accounts yet. Add your first SMTP account — until then, emails use the .env mail settings.</td></tr>
                                                    @endforelse
                                                    </tbody>
                                                </table>
                                                @if($accounts->hasPages())
                                                    <div class="mt-3 d-flex justify-content-end">
                                                        {{ $accounts->links() }}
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
            </div>
        </div>
    </section>
@stop
@section('page-specific-scripts')
    <script type="text/javascript">
        function sendTestEmail(accountId) {
            var input = document.getElementById('test-recipient-' + accountId);
            var recipient = prompt('Send the test email to:', input ? input.value : '');
            if (recipient === null) return;
            if (input) input.value = recipient;
            var form = document.getElementById('test-email-form-' + accountId);
            if (form) form.submit();
        }
    </script>
@endsection
