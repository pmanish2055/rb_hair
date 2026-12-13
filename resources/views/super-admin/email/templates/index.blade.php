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
                                        <h5 class="m-b-10">Email Templates</h5>
                                    </div>
                                    <ul class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{route('superadmin.dashboard')}}"><i class="feather icon-home"></i></a></li>
                                        <li class="breadcrumb-item"><a href="{{route('site-setting.edit',1)}}">Site Settings</a></li>
                                        <li class="breadcrumb-item"><a href="{{route('email-account.index')}}">Email Settings</a></li>
                                        <li class="breadcrumb-item active">Templates</li>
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
                                            <h5>Email Templates</h5>
                                            <small class="text-muted d-block mt-1">Enabled templates replace the standard email for that service. Disabled templates keep the standard email flowing.</small>
                                        </div>
                                        <div class="button-card text-right">
                                            <a href="{{route('email-routing.index')}}" class="btn btn-outline-primary"><i class="fas fa-share-alt"></i> Routing</a>
                                            <a href="{{route('email-template.create')}}"><button type="button" class="btn btn-success"><i class="fas fa-plus"></i> Add Template</button></a>
                                        </div>
                                        <div class="card-block">
                                            <div class="table-responsive">
                                                <table class="table table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>S.N.</th>
                                                            <th>Service</th>
                                                            <th>Subject</th>
                                                            <th>Status</th>
                                                            <th>Updated</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    @forelse($templates as $k=>$template)
                                                    <tr>
                                                        <td>{{ ($templates->currentPage() - 1) * $templates->perPage() + $k + 1 }}</td>
                                                        <td><strong>{{ $template->service_label }}</strong><div><small class="text-muted">{{ $template->service_key }}</small></div></td>
                                                        <td>{{ \Illuminate\Support\Str::limit($template->subject, 70) }}</td>
                                                        <td>
                                                            @if($template->is_enabled)
                                                                <span class="badge badge-success">Enabled</span>
                                                            @else
                                                                <span class="badge badge-secondary">Disabled</span>
                                                            @endif
                                                        </td>
                                                        <td><small class="text-muted">{{ $template->updated_at ? $template->updated_at->format('d M Y') : '—' }}</small></td>
                                                        <td style="white-space:nowrap;">
                                                            <a href="{{route('email-template.edit',$template->id)}}" class="btn btn-sm btn-primary" title="Edit"><i class="fas fa-edit"></i></a>
                                                            <button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#deleteTemplateModal-{{$k}}" title="Delete"><i class="fas fa-trash"></i></button>
                                                            <div class="modal fade" id="deleteTemplateModal-{{$k}}" tabindex="-1" role="dialog">
                                                                <div class="modal-dialog" role="document">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h4 class="modal-title" id="defaultModalLabel">Confirm Delete</h4>
                                                                        </div>
                                                                        <div class="modal-body">Delete the template for <b>{{ $template->service_label }}</b>? That service will go back to its standard email.</div>
                                                                        <div class="modal-footer">
                                                                            <a href="{{route('email-template.destroy',$template->id)}}" class="btn btn-danger">Delete</a>
                                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    @empty
                                                    <tr><td colspan="6" class="text-center text-muted">No templates yet.</td></tr>
                                                    @endforelse
                                                    </tbody>
                                                </table>
                                                @if($templates->hasPages())
                                                    <div class="mt-3 d-flex justify-content-end">
                                                        {{ $templates->links() }}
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
