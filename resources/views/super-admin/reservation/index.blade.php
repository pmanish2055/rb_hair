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
                                <h5 class="m-b-10">Booking List</h5>
                            </div>
                            <div class="button-card text-right">
                                <a href="{{ route('reservation.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Add New Booking
                                </a>
                            </div>
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('superadmin.dashboard') }}"><i class="feather icon-home"></i></a></li>
                                <li class="breadcrumb-item"><a href="{{ route('superadmin.dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item active">Booking List</li>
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
                                    <h5>All Bookings</h5>
                                </div>
                                <div class="card-block">
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>S.N.</th>
                                                    <th>Client</th>
                                                    <th>Phone</th>
                                                    <th>Date</th>
                                                    <th>Time</th>
                                                    <th>Stylist</th>
                                                    <th>Services</th>
                                                    <th>Payment</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($reservations as $k => $booking)
                                                @php
                                                    $staff = $booking->stylist_id ? \App\Models\Model\SuperAdmin\Staff\Staff::find($booking->stylist_id) : null;
                                                    $status = strtolower($booking->appointment_status ?? '') ?: strtolower($booking->is_approved ?? $booking->status ?? 'pending');
                                                    $badge = 'badge-secondary';
                                                    if ($status === 'completed') $badge = 'badge-dark';
                                                    elseif (in_array($status, ['yes','approved','active','confirmed'])) $badge = 'badge-success';
                                                    elseif (in_array($status, ['no','pending'])) $badge = 'badge-warning';
                                                    elseif (in_array($status, ['cancelled','canceled','rejected'])) $badge = 'badge-danger';
                                                @endphp
                                                <tr>
                                                    <td>{{ (method_exists($reservations, 'currentPage') ? ($reservations->currentPage() - 1) * $reservations->perPage() : 0) + $k + 1 }}</td>
                                                    <td>
                                                        <strong>{{ $booking->name }}</strong>
                                                        @if($booking->email)<div class="text-muted" style="font-size:12px;">{{ $booking->email }}</div>@endif
                                                    </td>
                                                    <td>{{ $booking->number }}</td>
                                                    <td>{{ $booking->booking_date ? \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') : '—' }}</td>
                                                    <td>{{ $booking->booking_time }}{{ $booking->booking_time_to ? ' - '.$booking->booking_time_to : '' }}</td>
                                                    <td>{{ $staff ? $staff->name : '—' }}</td>
                                                    <td style="max-width:220px;">
                                                        <div style="font-size:12px;color:#475569;">{{ \Illuminate\Support\Str::limit($booking->sub_categories ?: $booking->categories, 60) }}</div>
                                                    </td>
                                                    <td>
                                                        @php
                                                            $paymentStatus = strtolower($booking->payment_status ?? 'unpaid');
                                                            $paymentBadge = $paymentStatus === 'paid' ? 'badge-success' : ($paymentStatus === 'failed' ? 'badge-danger' : 'badge-secondary');
                                                        @endphp
                                                        <span class="badge {{ $paymentBadge }}">{{ ucfirst($paymentStatus) }}</span>
                                                        @if($booking->payment_amount)
                                                            <div class="text-muted" style="font-size:12px;">{{ $booking->payment_currency }} {{ number_format((float) $booking->payment_amount, 2) }}</div>
                                                        @endif
                                                    </td>
                                                    <td><span class="badge {{ $badge }}">{{ ucfirst($status) }}</span></td>
                                                    <td>
                                                        <div class="table-actions">
                                                            <a href="{{ route('reservation.further.details', $booking->id) }}" class="btn btn-sm btn-info" title="View"><i class="fas fa-eye"></i></a>
                                                            <a href="{{ route('booking.custom', $booking->id) }}" class="btn btn-sm btn-primary" title="Edit"><i class="fas fa-edit"></i></a>
                                                            <a href="{{ route('reservation.destroy', $booking->id) }}" class="btn btn-sm btn-danger confirm-delete" title="Delete"><i class="fas fa-trash-alt"></i></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                @empty
                                                <tr><td colspan="10" class="text-center text-muted p-4">No bookings found.</td></tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                    @if(method_exists($reservations, 'hasPages') && $reservations->hasPages())
                                        <div class="mt-3 d-flex justify-content-end">
                                            {{ $reservations->links() }}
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
</section>
@stop
