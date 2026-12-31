@extends('layouts.super-admin.layouts')
@section('content')
<link rel='stylesheet' href='{{asset('resources/super-admin/new-js/main.css')}}' />
@php
    $todayKey = \Carbon\Carbon::today()->format('Y-m-d');
    $monthKey = \Carbon\Carbon::today()->format('Y-m');
    $todayCount = $reservations->filter(function ($reservation) use ($todayKey) {
        return substr((string) $reservation->booking_date, 0, 10) === $todayKey;
    })->count();
    $monthCount = $reservations->filter(function ($reservation) use ($monthKey) {
        return substr((string) $reservation->booking_date, 0, 7) === $monthKey;
    })->count();
    $staffNames = $stafs->pluck('staff_name', 'id');
@endphp
<div class="pcoded-main-container">
        <div class="pcoded-wrapper">
            <div class="pcoded-content">
                <div class="pcoded-inner-content">
                    <!-- [ breadcrumb ] start -->
                    <div class="page-header">
                        <div class="page-block">
                            <div class="row align-items-center">
                                <div class="col-md-12">
                                    <div class="page-header-title">
                                        <h5 class="m-b-10">Booking List</h5>
                                    </div>
                                    <div class="button-card text-right ">
                                        <a href="{{route('reservation.create')}}" class="btn btn-success">
                                            <i class="fas fa-plus"></i> Add New Booking
                                        </a>
                                        <a href="{{route('reservation.index')}}" class="btn btn-secondary">
                                            <i class="fas fa-list"></i> Booking List
                                        </a>
                                    </div>
                                    <ul class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{ route('reservation.index') }}">All Booking</a> </li>
                                        <li class="breadcrumb-item"><a href="javascript:">Booking Calendar</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [ breadcrumb ] end -->
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="card booking-calendar-card">
                                <div class="card-header booking-calendar-header">
                                    <div>
                                        <h5>Staff Booking Calendar</h5>
                                        <p class="booking-calendar-subtitle">View and manage bookings by staff, day, week, and month.</p>
                                    </div>
                                    <div class="booking-calendar-stats">
                                        <div class="booking-stat">
                                            <span class="booking-stat-value">{{ $todayCount }}</span>
                                            <span class="booking-stat-label">Today</span>
                                        </div>
                                        <div class="booking-stat">
                                            <span class="booking-stat-value">{{ $monthCount }}</span>
                                            <span class="booking-stat-label">This Month</span>
                                        </div>
                                        <div class="booking-stat">
                                            <span class="booking-stat-value">{{ $stafs->count() }}</span>
                                            <span class="booking-stat-label">Active Staff</span>
                                        </div>
                                        <div class="booking-stat">
                                            <span class="booking-stat-value">{{ $approvedCount ?? 0 }}</span>
                                            <span class="booking-stat-label">Approved</span>
                                        </div>
                                        <div class="booking-stat">
                                            <span class="booking-stat-value">{{ $paidCount ?? 0 }}</span>
                                            <span class="booking-stat-label">Paid</span>
                                        </div>
                                        <div class="booking-stat">
                                            <span class="booking-stat-value" style="font-size:11px;line-height:1.5;padding-top:4px;"><span style="color:#334155;">&#9632;</span> Completed<br><span style="color:#16a34a;">&#9632;</span> Approved &amp; Paid<br><span style="color:#0e9f6e;">&#9632;</span> Approved (unpaid)<br><span style="color:#3b82f6;">&#9632;</span> Pending</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-block">
                                    <div id='calendar'></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<style>
    .booking-calendar-card { border: 1px solid #e6ebf2; border-radius: 16px; box-shadow: 0 10px 30px rgba(15,23,42,.05); overflow: hidden; }
    .booking-calendar-header { display: flex; align-items: center; justify-content: space-between; gap: 18px; padding: 20px 24px; border-bottom: 1px solid #e9eef5; background: linear-gradient(180deg, #ffffff 0%, #fbfcfe 100%); }
    .booking-calendar-header h5 { margin: 0; font-size: 18px; font-weight: 700; color: #1e293b; }
    .booking-calendar-subtitle { margin: 4px 0 0; font-size: 13px; color: #64748b; }
    .booking-calendar-card .card-block { padding: 20px 24px 24px; }

    .booking-calendar-stats { display: flex; align-items: stretch; gap: 10px; flex-shrink: 0; }
    .booking-stat {
        min-width: 78px;
        padding: 8px 12px;
        border: 1px solid #e6ebf2;
        border-radius: 10px;
        background: #fff;
        text-align: center;
    }
    .booking-stat-value { display: block; font-size: 18px; font-weight: 700; line-height: 1.2; color: #1e293b; }
    .booking-stat-label { display: block; margin-top: 2px; font-size: 10.5px; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; color: #94a3b8; white-space: nowrap; }


    /* Toolbar */
    .fc .fc-toolbar.fc-header-toolbar { margin-bottom: 18px; gap: 12px; flex-wrap: wrap; }
    .fc .fc-toolbar-title { font-size: 22px !important; font-weight: 700; color: #0f172a; letter-spacing: -0.01em; }
    .fc .fc-button-group { gap: 6px; }
    .fc .fc-button-group > .fc-button {
        float: none !important;
        margin: 0 !important;
        background: #fff !important;
        border: 1px solid #d7e0ea !important;
        color: #334155 !important;
    }
    .fc .fc-button-group > .fc-button:hover {
        background: #f8fafc !important;
        border-color: #bfdbfe !important;
        color: #1d4ed8 !important;
    }
    .fc .fc-button-group > .fc-button.fc-button-active,
    .fc .fc-button-group > .fc-button:active {
        background: #2563eb !important;
        border-color: #2563eb !important;
        color: #fff !important;
    }
    .fc .fc-button {
        background: #fff !important;
        border: 1px solid #d7e0ea !important;
        color: #334155 !important;
        box-shadow: none !important;
        text-transform: capitalize;
        font-weight: 600;
        font-size: 13px;
        border-radius: 9px !important;
        padding: 7px 14px;
        transition: all .15s ease;
    }
    .fc .fc-button:hover { background: #f8fafc !important; border-color: #bfdbfe !important; color: #1d4ed8 !important; }
    .fc .fc-button-primary:not(:disabled).fc-button-active,
    .fc .fc-button-primary:not(:disabled):active,
    .fc .fc-button-active {
        background: #2563eb !important;
        border-color: #2563eb !important;
        color: #fff !important;
    }
    .fc .fc-button:focus, .fc .fc-button-primary:focus { box-shadow: 0 0 0 3px rgba(37,99,235,.15) !important; }

    /* Grid */
    .fc .fc-scrollgrid { border: 1px solid #e6ebf2 !important; border-radius: 12px; overflow: hidden; }
    .fc .fc-scrollgrid td, .fc .fc-scrollgrid th { border-color: #edf2f7; }
    .fc .fc-col-header-cell { background: #f8fafc; }
    .fc .fc-col-header-cell-cushion {
        padding: 12px 8px;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .04em;
        text-decoration: none !important;
    }
    .fc .fc-daygrid-day-number {
        padding: 8px 10px;
        color: #334155;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
    }
    .fc .fc-daygrid-day.fc-day-today,
    .fc .fc-timegrid-col.fc-day-today { background: #f5f9ff !important; }
    .fc .fc-daygrid-day.fc-day-today .fc-daygrid-day-number {
        background: #2563eb;
        color: #fff;
        border-radius: 8px;
        min-width: 28px;
        text-align: center;
    }
    .fc .fc-daygrid-day-frame { min-height: 96px; }
    .fc .fc-day-other .fc-daygrid-day-number { color: #cbd5e1; }

    /* Timegrid */
    .fc .fc-timegrid-axis-cushion,
    .fc .fc-timegrid-slot-label-cushion {
        color: #64748b;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        text-decoration: none !important;
    }
    .fc .fc-timegrid-slot { height: 40px; }
    .fc .fc-timegrid-slot-label { vertical-align: top; }
    .fc .fc-timegrid-divider { padding: 0; border-color: #e6ebf2; }
    .fc .fc-timegrid-now-indicator-line { border-color: #ef4444; }
    .fc .fc-timegrid-now-indicator-arrow { border-color: #ef4444; }

    /* Events - consistent, readable */
    .fc .fc-event {
        border: 0 !important;
        border-radius: 8px !important;
        padding: 3px 6px;
        font-size: 12px;
        line-height: 1.3;
        overflow: hidden;
        box-shadow: 0 3px 8px rgba(37, 99, 235, 0.18);
        cursor: pointer;
    }
    .fc .fc-event:hover { filter: brightness(0.97); box-shadow: 0 5px 12px rgba(37, 99, 235, 0.26); }
    .fc .fc-daygrid-event { min-height: 30px; margin: 1px 4px 3px !important; }
    .fc .fc-daygrid-event .fc-event-main-frame { display: flex; flex-direction: column; justify-content: center; }
    .fc .fc-daygrid-event .fc-event-time { flex: none; font-size: 10px; line-height: 1.2; }
    .fc .fc-daygrid-event .fc-event-title { font-size: 11px; line-height: 1.25; font-weight: 600; }
    .fc .fc-daygrid-event .fc-event-main,
    .fc .fc-timegrid-event .fc-event-main {
        padding: 2px 2px;
        overflow: hidden;
    }
    .fc .fc-event-time { font-weight: 700; font-size: 11px; opacity: .95; }
    .fc .fc-event-title, .fc .fc-event-time {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        display: block;
    }
    .fc .fc-timegrid-event { min-height: 28px; margin: 1px 2px !important; }
    .fc .fc-timegrid-event .fc-event-main-frame { overflow: hidden; height: 100%; }
    .fc .fc-timegrid-event .fc-event-title {
        white-space: normal;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        font-size: 11px;
        line-height: 1.35;
        font-weight: 600;
    }
    .fc .fc-daygrid-more-link { color: #2563eb; font-weight: 700; font-size: 12px; padding: 2px 4px; }
    .fc .fc-popover { border-radius: 12px; border: 1px solid #e6ebf2; box-shadow: 0 12px 30px rgba(15,23,42,.12); }

    /* List view */
    .fc .fc-list { border: 1px solid #e6ebf2; border-radius: 12px; overflow: hidden; }
    .fc .fc-list-day-cushion { background: #f8fafc; }
    .fc .fc-list-event:hover td { background: #f8fafc; }
    .fc .fc-list-event-title a { color: #1e293b; font-weight: 600; text-decoration: none; }
    .fc .fc-list-event-time { color: #64748b; font-weight: 600; }

    @media (max-width: 991.98px) {
        .booking-calendar-header { flex-wrap: wrap; }
        .booking-calendar-header, .booking-calendar-card .card-block { padding: 16px; }
        .booking-calendar-stats { width: 100%; }
        .booking-stat { flex: 1; min-width: 0; }
        .fc .fc-toolbar.fc-header-toolbar { flex-direction: column; align-items: stretch; }
        .fc .fc-toolbar-chunk { display: flex; justify-content: center; flex-wrap: wrap; gap: 6px; }
        .fc .fc-toolbar-title { font-size: 20px !important; }
    }
    @media (max-width: 575.98px) {
        .booking-calendar-stats { gap: 6px; }
        .booking-stat { padding: 6px 8px; }
        .booking-stat-value { font-size: 16px; }
        .booking-stat-label { font-size: 9.5px; }
        .fc .fc-toolbar-title { font-size: 18px !important; }
        .fc .fc-button { padding: 6px 10px; font-size: 12px; }
    }
</style>
<script src='{{asset('resources/super-admin/new-js/fullcalendar-scheduler.min.js')}}'></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');

        var calendar = new FullCalendar.Calendar(calendarEl, {
            schedulerLicenseKey: 'CC-Attribution-NonCommercial-NoDerivatives',
            initialView: 'dayGridMonth',
            timeZone: 'UTC',
            height: 760,
            expandRows: true,
            slotMinTime: '09:00:00',
            slotMaxTime: '20:00:00',
            scrollTime: '09:00:00',
            slotDuration: '00:30:00',
            slotLabelInterval: '01:00',
            nowIndicator: true,
            allDaySlot: false,
            editable: false,
            selectable: false,
            navLinks: true,
            dayMaxEvents: 4,
            eventDisplay: 'block',
            eventTimeFormat: { hour: 'numeric', minute: '2-digit', meridiem: 'short' },
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,resourceTimeGridWeek,resourceTimeGridDay,listWeek'
            },
            resources: [
                @foreach($stafs as $staff)
                {
                    id: 'staff-{{$staff->id}}',
                    title: @json($staff->staff_name)
                },
                @endforeach
            ],
            events: [
                @foreach($reservations as $task)
                @php
                    $bookingDate = $task->booking_date ? \Carbon\Carbon::parse($task->booking_date)->format('Y-m-d') : null;
                    $startTime = $task->booking_time ? date('H:i:s', strtotime($task->booking_time)) : '09:00:00';
                    $endTime = $task->booking_time_to ? date('H:i:s', strtotime($task->booking_time_to)) : date('H:i:s', strtotime($startTime . ' +1 hour'));
                    if (strtotime($endTime) <= strtotime($startTime)) {
                        $endTime = date('H:i:s', strtotime($startTime . ' +1 hour'));
                    }
                    $service = trim($task->categories . ($task->sub_categories ? ' · ' . $task->sub_categories : ''));
                    $isApproved = ($task->is_approved ?? '') === 'yes';
                    $isCompleted = ($task->appointment_status ?? '') === 'completed';
                    $isPaid = ($task->payment_status ?? '') === 'paid';
                    $payLabel = $isPaid ? ('Paid' . (!empty($task->paid_at) ? ' ' . date('d M, g:i A', strtotime($task->paid_at)) : '')) : 'Unpaid';
                    $title = ($task->name ?: ('Booking #' . $task->id)) . ($isCompleted ? ' ✓ Completed' : ($isApproved ? ' ✓ Approved' : ''));
                @endphp
                @if($bookingDate)
                {
                    resourceId: 'staff-{{$task->stylist_id}}',
                    id: '{{ $task->id }}',
                    title: @json($title),
                    start: '{{ $bookingDate }}T{{ $startTime }}',
                    end: '{{ $bookingDate }}T{{ $endTime }}',
                    url: '{{ route('reservation.further.details', $task->id) }}',
                    extendedProps: {
                        service: @json($service),
                        staff: @json($staffNames[$task->stylist_id] ?? ''),
                        time: @json(trim(date('g:i A', strtotime($startTime)) . ' – ' . date('g:i A', strtotime($endTime)))),
                        approved: @json($isApproved),
                        completed: @json($isCompleted),
                        payment: @json($payLabel),
                        bookingDate: @json(date('d M Y', strtotime($bookingDate)))
                    },
                    backgroundColor: '{{ $isCompleted ? '#334155' : ($isApproved ? ($isPaid ? '#16a34a' : '#0e9f6e') : '#3b82f6') }}',
                    borderColor: '{{ $isCompleted ? '#1e293b' : ($isApproved ? ($isPaid ? '#15803d' : '#047857') : '#2563eb') }}',
                    textColor: '#ffffff'
                },
                @endif
                @endforeach
            ],
            eventDidMount: function(info) {
                var props = info.event.extendedProps || {};
                var details = [props.bookingDate, props.time, props.staff ? 'Staff: ' + props.staff : '', props.service, props.completed ? 'Completed ✓' : (props.approved ? 'Approved ✓' : 'Approval: Pending'), 'Payment: ' + (props.payment || 'Unpaid')];
                info.el.setAttribute('title', info.event.title + (details.filter(Boolean).length ? '\n' + details.filter(Boolean).join('\n') : ''));
                var titleEl = info.el.querySelector('.fc-event-title');
                if (titleEl) {
                    titleEl.textContent = titleEl.textContent + (props.completed ? ' ✓ Done' : (props.approved ? ' ✓' : '')) + ' · ' + (props.payment || 'Unpaid');
                }
                var timeEl = info.el.querySelector('.fc-event-time');
                if (timeEl) {
                    timeEl.textContent = timeEl.textContent
                        .replace(/(am|pm)/gi, function(match) { return ' ' + match.toUpperCase(); })
                        .replace(/\s+/g, ' ')
                        .trim();
                }
            }
        });

        calendar.render();
    });
</script>
@stop
