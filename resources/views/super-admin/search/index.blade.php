@extends('layouts.super-admin.layouts')
@section('content')
    <div class="pcoded-main-container">
        <div class="pcoded-wrapper">
            <div class="pcoded-content">
                <div class="pcoded-inner-content">
                    <div class="page-header">
                        <div class="page-block">
                            <div class="row align-items-center">
                                <div class="col-md-12">
                                    <div class="page-header-title">
                                        <h5 class="m-b-10">Search</h5>
                                    </div>
                                    <ul class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{ route('superadmin.dashboard') }}">Dashboard</a></li>
                                        <li class="breadcrumb-item"><a href="javascript:">Search Results</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="main-body">
                        <div class="page-wrapper">
                            <div class="card search-hero">
                                <div class="card-body">
                                    <div class="search-hero-copy">
                                        <h5>Search across the admin</h5>
                                        <p>Find bookings, clients, services, staff, products, pages, and more.</p>
                                    </div>
                                    <form method="get" action="{{ route('superadmin.search') }}" class="search-hero-form">
                                        <i class="fas fa-search"></i>
                                        <input type="text" name="key" class="form-control" value="{{ $key }}"
                                            placeholder="Type a name, email, phone, service, or page..." autofocus required>
                                        <button type="submit" class="btn btn-success">
                                            <i class="fas fa-arrow-right"></i> Search
                                        </button>
                                    </form>
                                </div>
                            </div>

                            @if($key === '')
                                <div class="card search-empty">
                                    <div class="card-body">
                                        <span class="search-empty-icon"><i class="fas fa-search"></i></span>
                                        <h5>Start typing to search</h5>
                                        <p>Search results will appear here, grouped by module.</p>
                                    </div>
                                </div>
                            @elseif(empty($groups))
                                <div class="card search-empty">
                                    <div class="card-body">
                                        <span class="search-empty-icon"><i class="fas fa-inbox"></i></span>
                                        <h5>No results for “{{ $key }}”</h5>
                                        <p>Try a different name, email, phone number, or keyword.</p>
                                    </div>
                                </div>
                            @else
                                <div class="search-summary">
                                    <span>{{ collect($groups)->sum(function ($group) { return count($group['items']); }) }} results</span>
                                    for “{{ $key }}”
                                </div>
                                <div class="row">
                                    @foreach($groups as $group)
                                        <div class="col-lg-6">
                                            <div class="card search-group-card">
                                                <div class="card-header">
                                                    <h5><span class="search-group-icon"><i class="fas {{ $group['icon'] }}"></i></span>{{ $group['label'] }}</h5>
                                                    <span class="search-group-count">{{ count($group['items']) }}</span>
                                                </div>
                                                <div class="search-result-list">
                                                    @foreach($group['items'] as $item)
                                                        <a href="{{ $item['url'] }}" class="search-result-item">
                                                            <span class="search-result-text">
                                                                <span class="search-result-title">{{ $item['title'] }}</span>
                                                                @if($item['meta'])
                                                                    <span class="search-result-meta">{{ $item['meta'] }}</span>
                                                                @endif
                                                            </span>
                                                            <i class="fas fa-chevron-right"></i>
                                                        </a>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .search-hero .card-body { display: flex; align-items: center; justify-content: space-between; gap: 24px; padding: 22px 24px; flex-wrap: wrap; }
        .search-hero-copy h5 { margin: 0 0 4px; font-size: 18px; font-weight: 700; color: #1e293b; }
        .search-hero-copy p { margin: 0; font-size: 13px; color: #64748b; }
        .search-hero-form { position: relative; display: flex; align-items: center; gap: 10px; flex: 1 1 520px; max-width: 720px; }
        .search-hero-form > i { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 14px; pointer-events: none; }
        .search-hero-form .form-control { height: 46px; padding-left: 42px; border-radius: 10px; background: #f8fafc; }
        .search-hero-form .form-control:focus { background: #fff; }
        .search-hero-form .btn { height: 46px; padding: 0 20px; white-space: nowrap; }
        .search-summary { margin: 0 0 14px; font-size: 13px; color: #64748b; }
        .search-summary > span { font-weight: 700; color: #1e293b; }
        .search-group-card { margin-bottom: 20px; }
        .search-group-card .card-header { padding: 16px 20px; }
        .search-group-card .card-header h5 { display: flex; align-items: center; gap: 10px; margin: 0; font-size: 15px; font-weight: 700; }
        .search-group-icon { display: inline-flex; align-items: center; justify-content: center; width: 30px; height: 30px; border-radius: 8px; background: #eff6ff; color: #2563eb; font-size: 12px; }
        .search-group-count { display: inline-flex; align-items: center; justify-content: center; min-width: 24px; height: 24px; padding: 0 8px; border-radius: 999px; background: #f1f5f9; color: #475569; font-size: 11px; font-weight: 700; }
        .search-result-list { display: flex; flex-direction: column; }
        .search-result-item { display: flex; align-items: center; justify-content: space-between; gap: 14px; padding: 12px 20px; border-top: 1px solid #edf1f7; color: inherit; text-decoration: none !important; transition: background .15s ease; }
        .search-result-item:first-child { border-top: 0; }
        .search-result-item:hover { background: #f8fafc; }
        .search-result-text { min-width: 0; }
        .search-result-title { display: block; font-size: 13.5px; font-weight: 600; color: #1e293b; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .search-result-meta { display: block; margin-top: 2px; font-size: 12px; color: #94a3b8; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .search-result-item > i { color: #cbd5e1; font-size: 11px; flex-shrink: 0; }
        .search-result-item:hover > i { color: #2563eb; }
        .search-empty .card-body { padding: 48px 24px; text-align: center; }
        .search-empty-icon { display: inline-flex; align-items: center; justify-content: center; width: 56px; height: 56px; margin-bottom: 14px; border-radius: 16px; background: #eff6ff; color: #2563eb; font-size: 20px; }
        .search-empty h5 { margin: 0 0 6px; font-size: 17px; font-weight: 700; color: #1e293b; }
        .search-empty p { margin: 0; font-size: 13px; color: #64748b; }
        @media (max-width: 767.98px) {
            .search-hero-form { flex-wrap: wrap; }
            .search-hero-form .btn { width: 100%; }
            .search-hero-form .form-control { width: 100%; }
            .search-hero-form > i { top: 23px; }
        }
    </style>
@endsection
