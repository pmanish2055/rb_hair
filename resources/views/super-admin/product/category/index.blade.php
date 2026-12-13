@extends('layouts.super-admin.layouts')
@section('content')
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
                                        <h5 class="m-b-10"></h5>
                                    </div>
                                    <ul class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{route('superadmin.dashboard')}}"><i class="feather icon-home"></i></a></li>
                                        <li class="breadcrumb-item"><a href="{{route('superadmin.dashboard')}}">Dashboard</a></li>
                                        <li class="breadcrumb-item"><a href="javascript:">Product Categories</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [ breadcrumb ] end -->
                    <div class="main-body">
                        <div class="page-wrapper">
                            <!-- [ Main Content ] start -->
                            <div class="row">
                                <!-- [ configuration table ] start -->
                                <div class="col-sm-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>Product Category List</h5>
                                        </div>
                                        <div class="button-card text-right ">
                                            @if(isset($parentId))<a href="{{route('product-category.create',$parentId)}}"><button type="button" class="btn btn-success"><i class="fas fa-plus"></i> Add Product Category</button></a>@else
                                                <a href="{{route('product-category.create')}}"><button type="button" class="btn btn-success"><i class="fas fa-plus"></i> Add Product Category</button></a>@endif
                                        </div>
                                        <div class="card-block">
                                            <div class="table-responsive">
                                                <table id="sortable" class="table table-hover todo-list ui-sortable">
                                                    <thead>
                                                    <tr>
                                                        <th>S.N.</th>
                                                        <th>Title</th>
                                                        <th>Childs</th>
                                                        <th>Products</th>
                                                        {{-- <th>Destinations</th> --}}
                                                        <th>Gallery</th>
                                                        <th>Created</th>
                                                        <th>Updated</th>
                                                        <th>Status</th>
                                                        <th>Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php $orders =''; $table='product_categories'; ?>
                                                    @foreach($categories as $k=>$category)
                                                        <?php $orders .= $category->order . ','; ?>
                                                        <tr class="unread" id="{{$category->id}}">
                                                            <td>{{$k+1}}</td>
                                                            <td>
                                                                <h6 class="mb-1">{{$category->title}}</h6>
                                                            </td>
                                                            <td><a href="{{route('product-category.parent.index',$category->id)}}"><i class="fas fa-list-ul"></i> {{$category->childs->count()}}</a></td>
                                                            <td><a href="{{route('product-by-category',$category->id)}}"><i class="fas fa-list-ul"></i> {{$category->products($category->id)}}</a></td>
                                                            {{-- <td> @foreach (explode(',',$category->destination) as $dest)
                                                                    {{\App\Helpers\TreeHelper::getCheckboxValue('destinations',$dest)->title}},
                                                                @endforeach
                                                            </td> --}}
                                                            <td>
                                                                <a href="{{route('category-gallery.index',$category->id)}}"><i class="fas fa-images"></i> {{$category->gallery->count()}}</a>
                                                            </td>
                                                            <td>
                                                                <h6 class="text-muted">{{date('d M Y', strtotime($category->created_at))}}</h6>
                                                            </td>
                                                            <td>
                                                                <h6 class="text-muted">{{date('d M Y', strtotime($category->updated_at))}}</h6>
                                                            </td>
                                                            <td>@if($category->status=='active')<a href="#!" class="label theme-bg text-white f-12">Active</a>@else<a href="#!" class="label theme-bg2 text-white f-12">Inactive</a>@endif</td>
                                                            <td>
                                                               <a href="{{ route('product-category.edit', $category->id) }}" class="btn btn-primary btn-sm">
                                                                    <i class="fas fa-edit"></i> Edit
                                                                </a>

                                                                <button class="btn btn-danger btn-sm" data-toggle="modal" data-target="#deleteModal-{{$k}}">
                                                                    <i class="fas fa-trash"></i> Delete
                                                                </button>
                                                               
                                                                <!-- delete -->
                                                                <div class="modal fade" id="deleteModal-{{$k}}" tabindex="-1" role="dialog">
                                                                    <div class="modal-dialog" role="document">
                                                                        <div class="modal-content">
                                                                            <div class="modal-header">
                                                                                <h4 class="modal-title" id="defaultModalLabel">Confirm Delete</h4>
                                                                            </div>
                                                                            <div class="modal-body">
                                                                                Are you sure you want to delete <b>{{$category->title}}</b>?</div>
                                                                            <div class="modal-footer">
                                                                                <a href="{{route('product-category.destroy',$category->id)}}" class="btn btn-danger">Delete</a>
                                                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                    </tbody>
                                                </table>
                                                <div class="mt-3 d-flex justify-content-end">
                                                    <ul class="pagination">
                                                        {!! $categories->render() !!}
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- [ configuration table ] end -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@stop
@section('page-specific-scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            $('#sortable').tableDnD({
                onDrop: function (table, row) {
//            alert($.tableDnD.serialize());
                    $.ajax({method:'POST',url:'{{route('ajax.sortable')}}',data:{ids_order: $.tableDnD.serialize(), orders: '<?php echo $orders; ?>', table: '<?php echo $table; ?>', _token: '{!! csrf_token() !!}'}});
                }
            });
        });
    </script>
@endsection