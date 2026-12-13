@extends('layouts.super-admin.layouts')
@section('content')
@php
    use Illuminate\Support\Str;
@endphp

    <section class="pcoded-main-container">
        <div class="pcoded-wrapper">
            <div class="pcoded-content">
                <div class="pcoded-inner-content">
                    <!-- [ breadcrumb ] start -->
                    <div class="page-header">
                        <div class="page-block">
                            <div class="row align-items-center">
                                <div class="col-md-12">
                                    <div class="page-header-title">
                                        <h5 class="m-b-10">Products</h5>
                                    </div>
                                    <ul class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{ route('superadmin.dashboard') }}"><i class="feather icon-home"></i></a></li>
                                        <li class="breadcrumb-item"><a href="{{ route('superadmin.dashboard') }}">Dashboard</a></li>
                                        <li class="breadcrumb-item">Products</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [ breadcrumb ] end -->
                    <div class="main-body">
                        <div class="page-wrapper">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="card">
                                        <div class="card-header d-flex justify-content-between">
                                            <h5>Product List</h5>
                                            <div>
                                                <a href="{{ route('product.create') }}" class="btn btn-success"><i class="fas fa-plus"></i> Add Product</a>
                                                <div class="btn-group">
                                                    <button type="button" class="btn btn-warning dropdown-toggle" data-toggle="dropdown">Action</button>
                                                    <div class="dropdown-menu">
                                                        <a class="dropdown-item" id="active" href="#" data-id="product">Active</a>
                                                        <a class="dropdown-item" id="deactive" href="#" data-id="product">Inactive</a>
                                                        <a class="dropdown-item" id="delete" href="#" data-id="product">Delete</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table id="sortable" class="table table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>S.N.</th>
                                                            <th>Title</th>
                                                            <th>Categories</th>
                                                            <th>Created</th>
                                                            <th>Updated</th>
                                                            <th>Status</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @forelse($products as $k => $product)
                                                        @if($product)
                                                        <tr id="{{ $product->id ?? '' }}">
                                                            <td>{{ $k + 1 }}</td>
                                                            <td>{{ Str::limit($product->title ?? 'Untitled', 25) }}</td>
                                                            <td>
                                                                @if($product->category)
                                                                    @foreach (explode(',', $product->category) as $category)
                                                                        @php
                                                                            $categoryTitle = \App\Helpers\TreeHelper::getCheckboxValue('product_categories', $category);
                                                                        @endphp
                                                                        {{ $categoryTitle->title ?? 'N/A' }},
                                                                    @endforeach
                                                                @else
                                                                    N/A
                                                                @endif
                                                            </td>
                                                            <td>{{ $product->created_at ? date('d M Y', strtotime($product->created_at)) : 'N/A' }}</td>
                                                            <td>{{ $product->updated_at ? date('d M Y', strtotime($product->updated_at)) : 'N/A' }}</td>
                                                            <td>
                                                                <a href="#" class="label {{ $product->status == 'active' ? 'theme-bg' : 'theme-bg2' }} text-white f-12">
                                                                    {{ $product->status == 'active' ? 'Approve' : 'Reject' }}
                                                                </a>
                                                            </td>
                                                            <td>
                                                                <a href="{{ route('product.edit', $product->id) }}" class="btn btn-primary btn-sm">
                                                                    <i class="fas fa-edit"></i> Edit
                                                                </a>

                                                                <button class="btn btn-danger btn-sm" data-toggle="modal" data-target="#deleteModal-{{$k}}">
                                                                    <i class="fas fa-trash"></i> Delete
                                                                </button>
                                                                <!-- Delete Modal -->
                                                                <div class="modal fade" id="deleteModal-{{ $k }}" tabindex="-1" role="dialog">
                                                                    <div class="modal-dialog" role="document">
                                                                        <div class="modal-content">
                                                                            <div class="modal-header">
                                                                                <h4 class="modal-title">Attention!</h4>
                                                                            </div>
                                                                            <div class="modal-body">
                                                                                Are you sure you want to delete <b>{{ $product->title ?? 'this product' }}</b>?
                                                                            </div>
                                                                            <div class="modal-footer">
                                                                                <a href="{{ route('product.destroy', $product->id ?? '') }}" class="btn btn-danger">Delete</a>
                                                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        @endif
                                                        @empty
                                                        <tr>
                                                            <td colspan="7" class="text-center">No products found</td>
                                                        </tr>
                                                        @endforelse
                                                    </tbody>
                                                </table>
                                                <div class="pagination-container mt-3 d-flex justify-content-end">
                                                    {!! $products->links() ?? '' !!}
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
@endsection

@section('page-specific-scripts')
    <script>
        $(document).ready(function() {
            $('#sortable').tableDnD({
                onDrop: function(table, row) {
                    $.ajax({
                        method: 'POST',
                        url: '{{ route('ajax.sortable') }}',
                        data: {
                            ids_order: $.tableDnD.serialize(),
                            _token: '{{ csrf_token() }}'
                        }
                    });
                }
            });
        });
    </script>
@endsection