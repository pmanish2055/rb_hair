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
                                        <h5 class="m-b-10">Career Applications</h5>
                                    </div>
                                    <ul class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{route('superadmin.dashboard')}}"><i class="feather icon-home"></i></a></li>
                                        <li class="breadcrumb-item"><a href="{{route('superadmin.dashboard')}}">Dashboard</a></li>
                                        <li class="breadcrumb-item"><a href="{{route('career.index')}}">Careers</a></li>
                                        <li class="breadcrumb-item active">Applications</li>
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
                                            <h5>Submitted Applications</h5>
                                            <small class="text-muted d-block mt-1">Applications are saved here even if the notification email fails — use Retry to resend through the currently configured email account.</small>
                                        </div>
                                        <div class="button-card text-right">
                                            <a href="{{route('email-log.index', ['status' => 'failed'])}}" class="btn btn-outline-danger"><i class="fas fa-history"></i> Failed Email Logs</a>
                                            <a href="{{route('email-routing.index')}}" class="btn btn-outline-primary"><i class="fas fa-share-alt"></i> Email Routing</a>
                                        </div>
                                        <div class="card-block">
                                            <div class="table-responsive">
                                                <table class="table table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>Date</th>
                                                            <th>Applicant</th>
                                                            <th>Contact</th>
                                                            <th>CV</th>
                                                            <th>Email Status</th>
                                                            <th>Sent Via</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    @forelse($applications as $application)
                                                    <tr>
                                                        <td><small>{{ $application->created_at ? $application->created_at->format('d M Y, g:i A') : '—' }}</small></td>
                                                        <td><strong>{{ $application->name }}</strong></td>
                                                        <td>
                                                            <small>{{ $application->email }}</small>
                                                            @if($application->phone)<div><small class="text-muted">{{ $application->phone }}</small></div>@endif
                                                            @if($application->address)<div><small class="text-muted">{{ $application->address }}</small></div>@endif
                                                        </td>
                                                        <td>
                                                            @if($application->cv_path && $application->cvUrl())
                                                                <a href="{{ $application->cvUrl() }}" target="_blank" rel="noopener"><i class="fas fa-file-alt"></i> {{ $application->cv_original_name ?: 'View CV' }}</a>
                                                            @else
                                                                <span class="text-muted">No CV</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <span class="badge {{ $application->email_status_badge }}">{{ ucfirst($application->email_status) }}</span>
                                                            @if($application->email_status === 'failed' && $application->emailLog && $application->emailLog->error_message)
                                                                <div><small class="text-danger">{{ \Illuminate\Support\Str::limit($application->emailLog->error_message, 90) }}</small></div>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if($application->emailLog && $application->emailLog->account)
                                                                <small>{{ $application->emailLog->account->email_address }}</small>
                                                            @elseif($application->emailLog)
                                                                <small class="text-muted">.env settings</small>
                                                            @else
                                                                <small class="text-muted">—</small>
                                                            @endif
                                                        </td>
                                                        <td style="white-space:nowrap;">
                                                            @if($application->email_status === 'failed' || $application->email_status === 'pending')
                                                                <form method="post" action="{{ route('career-applications.retry', $application->id) }}" style="display:inline;">
                                                                    {!! csrf_field() !!}
                                                                    <button type="submit" class="btn btn-sm btn-warning" title="Retry notification email"><i class="fas fa-redo"></i> Retry Email</button>
                                                                </form>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    @empty
                                                    <tr><td colspan="7" class="text-center text-muted">No career applications yet.</td></tr>
                                                    @endforelse
                                                    </tbody>
                                                </table>
                                                @if($applications->hasPages())
                                                    <div class="mt-3 d-flex justify-content-end">
                                                        {{ $applications->links() }}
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
