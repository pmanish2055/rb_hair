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
                                        <h5 class="m-b-10">Homepage Management</h5>
                                    </div>
                                    <ul class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{route('superadmin.dashboard')}}"><i class="feather icon-home"></i></a></li>
                                        <li class="breadcrumb-item"><a href="{{route('superadmin.dashboard')}}">Dashboard</a></li>
                                        <li class="breadcrumb-item"><a href="javascript:">Homepage Management</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="main-body">
                        <div class="page-wrapper">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="alert alert-info">
                                        Edit every homepage section here — headings, text, images, buttons, ordering and visibility.
                                        Hero slides are managed under <a href="{{ route('banner.index') }}"><strong>Hero Section</strong></a>
                                        and movable page banners under <a href="{{ route('section-banner.index') }}"><strong>Page Banners</strong></a>.
                                        Deactivating a section hides it from the homepage immediately after saving.
                                    </div>
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>Homepage Sections</h5>
                                        </div>
                                        <div class="card-block">
                                            <div class="table-responsive">
                                                <table class="table table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>S.N.</th>
                                                            <th style="width:110px">Image</th>
                                                            <th>Section</th>
                                                            <th>Heading</th>
                                                            <th>Status</th>
                                                            <th>Order</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    @forelse($sections as $i => $section)
                                                        <tr>
                                                            <td>{{ $i + 1 }}</td>
                                                            <td>
                                                                @if($section->imageUrl())
                                                                    <img src="{{ $section->imageUrl() }}" alt="{{ $section->label }}" style="width:96px;border-radius:8px;">
                                                                @else
                                                                    <span class="text-muted">No image</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <strong>{{ $section->label }}</strong><br>
                                                                <span class="label theme-bg2 text-white f-12">{{ $section->section_key }}</span>
                                                            </td>
                                                            <td>
                                                                @if($section->eyebrow)<small class="text-muted">{{ $section->eyebrow }}</small><br>@endif
                                                                {{ $section->title ?: '—' }}
                                                            </td>
                                                            <td>
                                                                @if($section->status == 'active')
                                                                    <span class="label theme-bg text-white f-12">Active</span>
                                                                @else
                                                                    <span class="label theme-bg2 text-white f-12">Hidden</span>
                                                                @endif
                                                            </td>
                                                            <td>{{ $section->sort_order }}</td>
                                                            <td>
                                                                <a href="{{ route('homepage-section.edit', $section->id) }}" class="btn btn-success btn-sm">
                                                                    <i class="fas fa-edit"></i> Edit
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="7" class="text-center text-muted">No homepage sections found. Run the database migration to create them.</td>
                                                        </tr>
                                                    @endforelse
                                                    </tbody>
                                                </table>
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
@endsection
