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
                                        <h5 class="m-b-10">Media Library</h5>
                                    </div>
                                    <ul class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{route('superadmin.dashboard')}}"><i class="feather icon-home"></i></a></li>
                                        <li class="breadcrumb-item"><a href="{{route('superadmin.dashboard')}}">Dashboard</a></li>
                                        <li class="breadcrumb-item"><a href="javascript:">Media Library</a></li>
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
                                        Central library for homepage-related uploads (Homepage Sections, Hero slides, Page Banners).
                                        An image can only be deleted here when no section still uses it. To stop using an image in one
                                        section while keeping it elsewhere, untick it in that section's edit page instead.
                                    </div>
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>Uploaded Images ({{ count($files) }})</h5>
                                        </div>
                                        <div class="card-block">
                                            @forelse($files as $file)
                                                <div class="d-inline-block text-center align-top m-2" style="width:190px;">
                                                    <img src="{{ asset($file['thumb']) }}" alt="{{ $file['name'] }}" style="width:180px;height:120px;object-fit:cover;border-radius:8px;">
                                                    <div class="mt-1" style="word-break:break-all;">
                                                        <strong>{{ $file['name'] }}</strong><br>
                                                        <span class="label theme-bg2 text-white f-12">{{ $file['folder'] }}</span>
                                                    </div>
                                                    @if(count($file['usage']) > 0)
                                                        <div class="mt-1">
                                                            <span class="label theme-bg text-white f-12">Used in {{ count($file['usage']) }} place(s)</span>
                                                            <div class="text-muted" style="font-size:11px;">{{ implode(', ', $file['usage']) }}</div>
                                                            <button type="button" class="btn btn-secondary btn-sm mt-1" disabled title="Still in use — remove it from those sections first">In use</button>
                                                        </div>
                                                    @else
                                                        <div class="mt-1">
                                                            <span class="label theme-bg text-white f-12">Not in use</span>
                                                        </div>
                                                        <form method="post" action="{{ route('media-library.destroy') }}" class="mt-1" onsubmit="return confirm('Permanently delete this image file? This cannot be undone.');">
                                                            {!! csrf_field() !!}
                                                            <input type="hidden" name="folder" value="{{ $file['folder'] }}">
                                                            <input type="hidden" name="file" value="{{ $file['name'] }}">
                                                            <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Delete</button>
                                                        </form>
                                                    @endif
                                                </div>
                                            @empty
                                                <p class="text-muted text-center">No uploaded images found in the managed folders yet.</p>
                                            @endforelse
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
