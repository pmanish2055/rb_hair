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
                                        <h5 class="m-b-10">Email Logs</h5>
                                    </div>
                                    <ul class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{route('superadmin.dashboard')}}"><i class="feather icon-home"></i></a></li>
                                        <li class="breadcrumb-item"><a href="{{route('site-setting.edit',1)}}">Site Settings</a></li>
                                        <li class="breadcrumb-item"><a href="{{route('email-account.index')}}">Email Settings</a></li>
                                        <li class="breadcrumb-item active">Email Logs</li>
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
                                            <h5>Email Sending History</h5>
                                            <small class="text-muted d-block mt-1">Every send attempt is recorded here, including failures with their error messages. Failed emails can be retried.</small>
                                        </div>
                                        <div class="card-block">
                                            <div class="mb-3">
                                                <a href="{{ route('email-log.index') }}" class="btn btn-sm {{ $status === '' ? 'btn-primary' : 'btn-outline-primary' }}">All</a>
                                                <a href="{{ route('email-log.index', ['status' => 'sent']) }}" class="btn btn-sm {{ $status === 'sent' ? 'btn-primary' : 'btn-outline-primary' }}">Sent</a>
                                                <a href="{{ route('email-log.index', ['status' => 'failed']) }}" class="btn btn-sm {{ $status === 'failed' ? 'btn-primary' : 'btn-outline-primary' }}">Failed</a>
                                                <a href="{{ route('email-log.index', ['status' => 'skipped']) }}" class="btn btn-sm {{ $status === 'skipped' ? 'btn-primary' : 'btn-outline-primary' }}">Skipped</a>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>Date</th>
                                                            <th>Service</th>
                                                            <th>Account</th>
                                                            <th>Recipient</th>
                                                            <th>Subject</th>
                                                            <th>Status</th>
                                                            <th>Attempts</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    @forelse($logs as $log)
                                                    <tr>
                                                        <td><small>{{ $log->created_at ? $log->created_at->format('d M Y, g:i A') : '—' }}</small></td>
                                                        <td><strong>{{ $log->service_key }}</strong></td>
                                                        <td>
                                                            @if($log->account)
                                                                <small>{{ $log->account->email_address }}</small>
                                                            @else
                                                                <small class="text-muted">.env settings</small>
                                                            @endif
                                                        </td>
                                                        <td><small>{{ \Illuminate\Support\Str::limit($log->recipient, 36) }}</small></td>
                                                        <td><small>{{ \Illuminate\Support\Str::limit($log->subject, 44) }}</small></td>
                                                        <td>
                                                            <span class="badge {{ $log->status_badge }}">{{ ucfirst($log->status) }}</span>
                                                            @if($log->status === 'failed' && $log->error_message)
                                                                <div><small class="text-danger">{{ \Illuminate\Support\Str::limit($log->error_message, 60) }}</small></div>
                                                            @endif
                                                        </td>
                                                        <td>{{ $log->attempts }}</td>
                                                        <td style="white-space:nowrap;">
                                                            <button type="button" class="btn btn-sm btn-info" data-toggle="modal" data-target="#viewLogModal-{{ $log->id }}" title="View details"><i class="fas fa-eye"></i></button>
                                                            @if($log->status === 'failed')
                                                                <form method="post" action="{{ route('email-log.retry', $log->id) }}" style="display:inline;">
                                                                    {!! csrf_field() !!}
                                                                    <button type="submit" class="btn btn-sm btn-warning" title="Retry sending"><i class="fas fa-redo"></i> Retry</button>
                                                                </form>
                                                            @endif
                                                            <div class="modal fade" id="viewLogModal-{{ $log->id }}" tabindex="-1" role="dialog">
                                                                <div class="modal-dialog modal-lg" role="document">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h4 class="modal-title" id="defaultModalLabel">Email Log #{{ $log->id }}</h4>
                                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                                                        </div>
                                                                        <div class="modal-body text-left">
                                                                            <p><strong>Service:</strong> {{ $log->service_key }}<br>
                                                                            <strong>Recipient:</strong> {{ $log->recipient }}<br>
                                                                            <strong>Subject:</strong> {{ $log->rendered_subject ?: $log->subject }}<br>
                                                                            <strong>Status:</strong> {{ ucfirst($log->status) }} (attempts: {{ $log->attempts }})<br>
                                                                            <strong>Sent at:</strong> {{ $log->sent_at ? $log->sent_at->format('d M Y, g:i A') : '—' }}</p>
                                                                            @if($log->error_message)
                                                                                <p><strong>Error:</strong></p>
                                                                                <pre class="text-danger" style="white-space:pre-wrap;">{{ $log->error_message }}</pre>
                                                                            @endif
                                                                            <p><strong>Body:</strong></p>
                                                                            <iframe title="Email body preview" style="width:100%;height:320px;border:1px solid #ddd;background:#fff;" srcdoc="{{ e($log->rendered_body ?: '(no stored body)') }}"></iframe>
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    @empty
                                                    <tr><td colspan="8" class="text-center text-muted">No emails logged yet. Sent emails will appear here once mail is flowing.</td></tr>
                                                    @endforelse
                                                    </tbody>
                                                </table>
                                                @if($logs->hasPages())
                                                    <div class="mt-3 d-flex justify-content-end">
                                                        {{ $logs->links() }}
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
