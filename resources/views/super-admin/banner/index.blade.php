
@extends('layouts.super-admin.layouts')

@section('content')

<section class="pcoded-main-container">
    <div class="pcoded-wrapper">
        <div class="pcoded-content">
            <div class="pcoded-inner-content">

                {{-- Page Header --}}
                <div class="page-header">
                    <div class="page-block">
                        <div class="row align-items-center">
                            <div class="col-md-12">

                                <div class="page-header-title">
                                    <h5 class="m-b-10">Hero Section</h5>
                                </div>

                                <ul class="breadcrumb">
                                    <li class="breadcrumb-item">
                                        <a href="{{ route('superadmin.dashboard') }}">
                                            <i class="feather icon-home"></i>
                                        </a>
                                    </li>

                                    <li class="breadcrumb-item">
                                        <a href="{{ route('superadmin.dashboard') }}">
                                            Dashboard
                                        </a>
                                    </li>

                                    <li class="breadcrumb-item">
                                        <a href="javascript:void(0)">Hero Section</a>
                                    </li>
                                </ul>

                            </div>
                        </div>
                    </div>
                </div>

                {{-- Main Content --}}
                <div class="main-body">
                    <div class="page-wrapper">

                        <div class="row">
                            <div class="col-sm-12">

                                <div class="card">

                                    {{-- Card Header --}}
                                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap">

                                        <h5 class="mb-0">Hero Section Slides</h5>

                                        <a href="{{ route('banner.create') }}"
                                           class="btn btn-success">
                                            <i class="fas fa-plus mr-1"></i>
                                            Add Slide
                                        </a>

                                    </div>

                                    <div class="card-block">

                                        <div class="table-responsive">

                                            <table id="sortable"
                                                   class="table table-hover todo-list ui-sortable">

                                                <thead>
                                                    <tr>
                                                        <th>Order</th>
                                                        <th>Title</th>
                                                        <th>Image</th>
                                                        <th>Show On</th>
                                                        <th>Created</th>
                                                        <th>Updated</th>
                                                        <th>Status</th>
                                                        <th style="min-width:150px;">Action</th>
                                                    </tr>
                                                </thead>

                                                <tbody>

                                                @php
                                                    $orders = '';
                                                    $table = 'banners';
                                                @endphp

                                                @foreach($banners as $k => $banner)

                                                    @php
                                                        $orders .= $banner->order . ',';
                                                    @endphp

                                                    <tr id="{{ $banner->id }}">

                                                        {{-- Order --}}
                                                        <td>
                                                            {{ $banner->order }}
                                                        </td>

                                                        {{-- Title --}}
                                                        <td>
                                                            <h6 class="mb-1">
                                                                {{ $banner->title }}
                                                            </h6>
                                                        </td>

                                                        {{-- Image / Video --}}
                                                        <td>

                                                            @if(($banner->media_type ?? 'image') === 'video' && !empty($banner->video))

                                                                <div style="width:96px;">

                                                                    <div style="
                                                                        position:relative;
                                                                        width:96px;
                                                                        height:58px;
                                                                        border-radius:6px;
                                                                        overflow:hidden;
                                                                        background:#111;
                                                                    ">

                                                                        @if(!empty($banner->image))
                                                                            <img
                                                                                src="{{ asset('uploads/Banner/thumbnail/'.$banner->image) }}"
                                                                                alt="Poster"
                                                                                style="width:100%;height:100%;object-fit:cover;opacity:.85;"
                                                                            >
                                                                        @endif

                                                                        <span style="
                                                                            position:absolute;
                                                                            inset:0;
                                                                            display:flex;
                                                                            align-items:center;
                                                                            justify-content:center;
                                                                            color:#fff;
                                                                            font-size:18px;
                                                                        ">
                                                                            <i class="fas fa-play-circle"></i>
                                                                        </span>

                                                                    </div>

                                                                    <span class="badge badge-primary mt-1">
                                                                        Video
                                                                    </span>

                                                                </div>

                                                            @else

                                                                <div class="image-trap">

                                                                    @if(!empty($banner->image))

                                                                        <a
                                                                            href="{{ asset('uploads/Banner/thumbnail/'.$banner->image) }}"
                                                                            data-toggle="lightbox"
                                                                            data-gallery="multiimages"
                                                                            class="img-responsive"
                                                                        >

                                                                            <img
                                                                                src="{{ asset('uploads/Banner/thumbnail/'.$banner->image) }}"
                                                                                alt="Banner image"
                                                                                style="width:70px;"
                                                                            >

                                                                            <div class="g-title">
                                                                                <i class="fa fa-search"></i>
                                                                            </div>

                                                                        </a>

                                                                    @else

                                                                        <span class="text-muted small">
                                                                            No image
                                                                        </span>

                                                                    @endif

                                                                </div>

                                                                <span class="badge badge-light mt-1">
                                                                    Image
                                                                </span>

                                                            @endif

                                                        </td>

                                                        {{-- Display Location --}}
                                                        <td>
                                                            <span class="label theme-bg2 text-white f-12">
                                                                {{ $banner->display_location_text }}
                                                            </span>
                                                        </td>

                                                        {{-- Created Date --}}
                                                        <td>
                                                            <h6 class="text-muted">
                                                                {{ date('d M Y', strtotime($banner->created_at)) }}
                                                            </h6>
                                                        </td>

                                                        {{-- Updated Date --}}
                                                        <td>
                                                            <h6 class="text-muted">
                                                                {{ date('d M Y', strtotime($banner->updated_at)) }}
                                                            </h6>
                                                        </td>

                                                        {{-- Status --}}
                                                        <td>

                                                            <form
                                                                method="POST"
                                                                action="{{ route('banner.toggle-status', $banner->id) }}"
                                                                class="d-inline no-form-actions"
                                                            >
                                                                @csrf

                                                                <button
                                                                    type="submit"
                                                                    class="label {{ $banner->status === 'active' ? 'theme-bg' : 'theme-bg2' }} text-white f-12 border-0"
                                                                    style="cursor:pointer;"
                                                                    title="Click to {{ $banner->status === 'active' ? 'Deactivate' : 'Activate' }} slide"
                                                                >
                                                                    {{ $banner->status === 'active' ? 'Active' : 'Inactive' }}
                                                                </button>

                                                            </form>

                                                        </td>

                                                        {{-- Actions --}}
                                                        <td>

                                                            <div class="d-flex align-items-center"
                                                                 style="gap:8px;">

                                                                {{-- Edit Button --}}
                                                                <a
                                                                    href="{{ route('banner.edit', $banner->id) }}"
                                                                    title="Edit slide"
                                                                    class="btn btn-light btn-sm"
                                                                    style="
                                                                        width:40px;
                                                                        height:40px;
                                                                        display:inline-flex;
                                                                        align-items:center;
                                                                        justify-content:center;
                                                                        border:1px solid #e5e7eb;
                                                                        border-radius:10px;
                                                                        color:#475569;
                                                                        background:#fff;
                                                                        padding:0;
                                                                    "
                                                                >
                                                                    <i class="fas fa-edit"></i>
                                                                </a>

                                                                {{-- Delete Button --}}
                                                                <button
                                                                    type="button"
                                                                    title="Delete slide"
                                                                    data-toggle="modal"
                                                                    data-target="#deleteModal-{{ $k }}"
                                                                    class="btn btn-light btn-sm"
                                                                    style="
                                                                        width:40px;
                                                                        height:40px;
                                                                        display:inline-flex;
                                                                        align-items:center;
                                                                        justify-content:center;
                                                                        border:1px solid #e5e7eb;
                                                                        border-radius:10px;
                                                                        color:#64748b;
                                                                        background:#fff;
                                                                        padding:0;
                                                                    "
                                                                >
                                                                    <i class="fas fa-trash"></i>
                                                                </button>

                                                                {{-- Duplicate Button --}}
                                                                <form
                                                                    method="POST"
                                                                    action="{{ route('banner.duplicate', $banner->id) }}"
                                                                    class="d-inline no-form-actions"
                                                                >
                                                                    @csrf

                                                                    <button
                                                                        type="submit"
                                                                        title="Duplicate as inactive"
                                                                        class="btn btn-light btn-sm"
                                                                        style="
                                                                            width:40px;
                                                                            height:40px;
                                                                            display:inline-flex;
                                                                            align-items:center;
                                                                            justify-content:center;
                                                                            border:1px solid #e5e7eb;
                                                                            border-radius:10px;
                                                                            color:#1683e8;
                                                                            background:#fff;
                                                                            padding:0;
                                                                        "
                                                                    >
                                                                        <i class="fas fa-copy"></i>
                                                                    </button>

                                                                </form>

                                                            </div>

                                                            {{-- Delete Confirmation Modal --}}
                                                            <div
                                                                class="modal fade"
                                                                id="deleteModal-{{ $k }}"
                                                                tabindex="-1"
                                                                role="dialog"
                                                                aria-labelledby="deleteModalTitle-{{ $k }}"
                                                                aria-hidden="true"
                                                            >

                                                                <div class="modal-dialog modal-dialog-centered"
                                                                     role="document">

                                                                    <div class="modal-content"
                                                                         style="
                                                                            border:0;
                                                                            border-radius:12px;
                                                                            overflow:hidden;
                                                                         ">

                                                                        {{-- Modal Header --}}
                                                                        <div class="modal-header"
                                                                             style="
                                                                                border-bottom:1px solid #f0f0f0;
                                                                                padding:20px 24px;
                                                                             ">

                                                                            <h5
                                                                                class="modal-title"
                                                                                id="deleteModalTitle-{{ $k }}"
                                                                                style="
                                                                                    font-weight:600;
                                                                                    color:#292d29;
                                                                                "
                                                                            >
                                                                                Confirm Delete
                                                                            </h5>

                                                                            <button
                                                                                type="button"
                                                                                class="close"
                                                                                data-dismiss="modal"
                                                                                aria-label="Close"
                                                                            >
                                                                                <span aria-hidden="true">&times;</span>
                                                                            </button>

                                                                        </div>

                                                                        {{-- Modal Body --}}
                                                                        <div class="modal-body"
                                                                             style="
                                                                                padding:24px;
                                                                                color:#64748b;
                                                                                font-size:14px;
                                                                                line-height:1.7;
                                                                             ">

                                                                            Are you sure you want to delete

                                                                            <strong style="color:#292d29;">
                                                                                {{ $banner->title }}
                                                                            </strong>?

                                                                            <p class="mb-0 mt-2">
                                                                                This action cannot be undone.
                                                                            </p>

                                                                        </div>

                                                                        {{-- Modal Footer --}}
                                                                        <div class="modal-footer"
                                                                             style="
                                                                                border-top:1px solid #f0f0f0;
                                                                                padding:16px 24px;
                                                                             ">

                                                                            {{-- Delete Only --}}
                                                                            <a
                                                                                href="{{ route('banner.destroy', $banner->id) }}"
                                                                                class="btn btn-danger"
                                                                                style="
                                                                                    min-width:110px;
                                                                                    padding:10px 22px;
                                                                                    border-radius:7px;
                                                                                    font-weight:600;
                                                                                "
                                                                            >
                                                                                <i class="fas fa-trash mr-1"></i>
                                                                                Delete
                                                                            </a>

                                                                        </div>

                                                                    </div>

                                                                </div>

                                                            </div>

                                                        </td>

                                                    </tr>

                                                @endforeach

                                                </tbody>

                                            </table>

                                            {{-- Pagination --}}
                                            <div class="mt-3 d-flex justify-content-end">

                                                <ul class="pagination">
                                                    {!! $banners->render() !!}
                                                </ul>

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
    </div>
</section>

@stop


{{-- Page Specific Scripts --}}
@section('page-specific-scripts')

<script type="text/javascript">

    $(document).ready(function () {

        // Hero slide sorting
        $('#sortable').tableDnD({

            onDrop: function (table, row) {

                $.ajax({

                    method: 'POST',

                    url: '{{ route('ajax.sortable') }}',

                    data: {
                        ids_order: $.tableDnD.serialize(),
                        orders: '{{ $orders }}',
                        table: '{{ $table }}',
                        _token: '{{ csrf_token() }}'
                    }

                });

            }

        });

    });

</script>

@endsection
