@extends('layouts.super-admin.layouts')
@section('content')
<style>
  .infography-chart canvas { max-width: 100% !important; width: 100% !important; height: auto !important; }
  .info-stat-card { border: 1px solid #e8edf3; border-radius: 12px; box-shadow: none; height: 100%; background:#fff; }
  .info-stat-card .card-block { padding: 16px 18px; }
  .info-stat-top { display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:10px; }
  .info-stat-label { font-size: 11px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; color: #64748b; margin: 0; line-height:1.3; }
  .info-stat-value { font-size: 22px; font-weight: 700; color: #0f172a; line-height: 1.2; margin: 0; word-break: break-word; }
  .info-stat-icon { width: 36px; height: 36px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; font-size: 14px; flex-shrink:0; }
  .info-stat-icon.green { background:#ecfdf5; color:#059669; }
  .info-stat-icon.blue { background:#eff6ff; color:#2563eb; }
  .info-stat-icon.amber { background:#fffbeb; color:#d97706; }
  .info-stat-icon.purple { background:#f5f3ff; color:#7c3aed; }
  .info-stat-icon.rose { background:#fff1f2; color:#e11d48; }
  .info-stat-icon.cyan { background:#ecfeff; color:#0891b2; }
  .info-chart-card { border: 1px solid #e8edf3; border-radius: 12px; box-shadow: none; height: 100%; background:#fff; }
  .info-chart-card .card-header { background: #fff; border-bottom: 1px solid #eef2f7; padding: 14px 18px; }
  .info-chart-card .card-header h5 { margin: 0; font-size: 14px; font-weight: 700; color: #1e293b; }
  .info-chart-card .card-block { padding: 16px 18px; }
  .info-chart-card .infography-chart { min-height: 260px; }
  @media (max-width: 991.98px) { .info-stat-value { font-size: 20px; } }
</style>
<section class="pcoded-main-container">
    <div class="pcoded-wrapper">
        <div class="pcoded-content">
            <div class="pcoded-inner-content">
                <div class="page-header">
                    <div class="page-block">
                        <div class="row align-items-center">
                            <div class="col-md-12">
                                <div class="page-header-title"><h5 class="m-b-10">System Infography</h5></div>
                                <ul class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('superadmin.dashboard') }}"><i class="feather icon-home"></i></a></li>
                                    <li class="breadcrumb-item"><a href="{{ route('superadmin.dashboard') }}">Dashboard</a></li>
                                    <li class="breadcrumb-item active">System Infography</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="main-body">
                    <div class="page-wrapper">
                        <div class="row">
                            <div class="col-xl-2 col-md-4 col-sm-6 mb-3">
                                <div class="card info-stat-card"><div class="card-block">
                                    <div class="info-stat-top"><div class="info-stat-label">Cash Today</div><div class="info-stat-icon green"><i class="fas fa-money-bill-wave"></i></div></div>
                                    <div class="info-stat-value">${{ $today_price }}</div>
                                </div></div>
                            </div>
                            <div class="col-xl-2 col-md-4 col-sm-6 mb-3">
                                <div class="card info-stat-card"><div class="card-block">
                                    <div class="info-stat-top"><div class="info-stat-label">Card Today</div><div class="info-stat-icon amber"><i class="fas fa-credit-card"></i></div></div>
                                    <div class="info-stat-value">${{ $today_card_price }}</div>
                                </div></div>
                            </div>
                            <div class="col-xl-2 col-md-4 col-sm-6 mb-3">
                                <div class="card info-stat-card"><div class="card-block">
                                    <div class="info-stat-top"><div class="info-stat-label">Total Income</div><div class="info-stat-icon blue"><i class="fas fa-chart-line"></i></div></div>
                                    <div class="info-stat-value">${{ $sum_price }}</div>
                                </div></div>
                            </div>
                            <div class="col-xl-2 col-md-4 col-sm-6 mb-3">
                                <div class="card info-stat-card"><div class="card-block">
                                    <div class="info-stat-top"><div class="info-stat-label">Clients</div><div class="info-stat-icon purple"><i class="fas fa-users"></i></div></div>
                                    <div class="info-stat-value">{{ number_format($totalClients ?? 0) }}</div>
                                </div></div>
                            </div>
                            <div class="col-xl-2 col-md-4 col-sm-6 mb-3">
                                <div class="card info-stat-card"><div class="card-block">
                                    <div class="info-stat-top"><div class="info-stat-label">Bookings</div><div class="info-stat-icon rose"><i class="fas fa-calendar-check"></i></div></div>
                                    <div class="info-stat-value">{{ number_format($totalBookings ?? 0) }}</div>
                                </div></div>
                            </div>
                            <div class="col-xl-2 col-md-4 col-sm-6 mb-3">
                                <div class="card info-stat-card"><div class="card-block">
                                    <div class="info-stat-top"><div class="info-stat-label">Services</div><div class="info-stat-icon cyan"><i class="fas fa-concierge-bell"></i></div></div>
                                    <div class="info-stat-value">{{ number_format($totalServices ?? 0) }}</div>
                                </div></div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 mb-4">
                                <div class="card info-chart-card">
                                    <div class="card-header"><h5>Monthly Revenue ({{ date('Y') }})</h5></div>
                                    <div class="card-block"><div class="infography-chart" style="width:100%;overflow-x:auto;">{!! $revenueChart->html() !!}</div></div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-6 mb-4">
                                <div class="card info-chart-card">
                                    <div class="card-header"><h5>Booking Status</h5></div>
                                    <div class="card-block"><div class="infography-chart" style="width:100%;overflow-x:auto;min-height:280px;">{!! $statusPie->html() !!}</div></div>
                                </div>
                            </div>
                            <div class="col-lg-6 mb-4">
                                <div class="card info-chart-card">
                                    <div class="card-header"><h5>Recommendation Sources</h5></div>
                                    <div class="card-block"><div class="infography-chart" style="width:100%;overflow-x:auto;min-height:280px;">{!! $pie->html() !!}</div></div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 mb-4">
                                <div class="card info-chart-card">
                                    <div class="card-header"><h5>Bookings This Year</h5></div>
                                    <div class="card-block"><div class="infography-chart" style="width:100%;overflow-x:auto;">{!! $bookingChart->html() !!}</div></div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 mb-4">
                                <div class="card info-chart-card">
                                    <div class="card-header"><h5>Services Overview</h5></div>
                                    <div class="card-block"><div class="infography-chart" style="width:100%;overflow-x:auto;">{!! $per->html() !!}</div></div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 mb-4">
                                <div class="card info-chart-card">
                                    <div class="card-header"><h5>Total Clients by Month</h5></div>
                                    <div class="card-block"><div class="infography-chart" style="width:100%;overflow-x:auto;">{!! $chart->html() !!}</div></div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 mb-4">
                                <div class="card info-chart-card">
                                    <div class="card-header"><h5>Filter by Date</h5></div>
                                    <div class="card-block">
                                        <form method="post" action="{{ route('search.infography') }}" class="form-inline flex-wrap no-form-actions" style="gap:10px;">
                                            {!! csrf_field() !!}
                                            <label class="mb-0 mr-2">Select Date</label>
                                            <input type="text" class="form-control" id="d_auto" placeholder="Choose Date" name="date_value" value="{{ old('date_created', \Carbon\Carbon::today()->format('m/d/Y')) }}" style="max-width:220px;">
                                            <button type="submit" name="search" class="btn btn-primary"><i class="fas fa-search"></i> Search</button>
                                            <span class="text-danger">{{ $errors->first('date_value') }}</span>
                                        </form>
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

{!! Charts::scripts() !!}
<script>
if (window.Chart && Chart.defaults) {
  if (Chart.defaults.global) { Chart.defaults.global.defaultFontSize = 13; Chart.defaults.global.defaultFontColor = '#475569'; }
  if (Chart.defaults.font) { Chart.defaults.font.size = 13; Chart.defaults.color = '#475569'; }
}
</script>
{!! $chart->script() !!}
{!! $pie->script() !!}
{!! $per->script() !!}
{!! $bookingChart->script() !!}
{!! $statusPie->script() !!}
{!! $revenueChart->script() !!}
@stop
