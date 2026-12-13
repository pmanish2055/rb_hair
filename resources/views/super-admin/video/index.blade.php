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
                                        <h5 class="m-b-10">Videos</h5>
                                    </div>
                                    <ul class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{route('superadmin.dashboard')}}"><i class="feather icon-home"></i></a></li>
                                        <li class="breadcrumb-item"><a href="{{route('superadmin.dashboard')}}">Dashboard</a></li>
                                        <li class="breadcrumb-item"><a href="javascript:">Videos</a></li>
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
                                            <h5>Homepage Videos</h5>
                                            <small class="text-muted d-block mt-1">Drag rows to reorder. Active videos appear in the video section below the products on the homepage.</small>
                                        </div>
                                        <div class="button-card text-right ">
                                            <a href="{{route('video.create')}}"><button type="button" class="btn btn-success"><i class="fas fa-plus"></i> Add Video</button></a>
                                        </div>
                                        <div class="card-block">
                                            <div class="table-responsive">
                                                <table id="sortable" class="table table-hover todo-list ui-sortable">
                                                    <thead>
                                                        <tr>
                                                            <th>S.N.</th>
                                                            <th>Cover</th>
                                                            <th>Title</th>
                                                            <th>Source</th>
                                                            <th>Link</th>
                                                            <th>Status</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php $orders =''; $table='videos'; ?>
                                                    @forelse($videos as $k=>$video)
                                                        <?php $orders .= $video->order . ','; ?>
                                                    <tr id="{{$video->id}}">
                                                        <td>{{ ($videos->currentPage() - 1) * $videos->perPage() + $k + 1 }}</td>
                                                        <td>
                                                            @php $videoThumb = $video->thumbnailUrl(); @endphp
                                                            @if($videoThumb)
                                                                <img src="{{ $videoThumb }}" alt="{{ $video->title }}" style="width:56px;height:56px;object-fit:cover;border-radius:8px;" onerror="this.onerror=null;this.src='{{ !empty($video->thumbnail) ? asset('uploads/Video/'.$video->thumbnail) : $videoThumb }}';">
                                                            @else
                                                                <span style="display:inline-flex;width:56px;height:56px;border-radius:8px;background:#145C39;color:#fff;align-items:center;justify-content:center;font-size:18px;"><i class="fas fa-play"></i></span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <h6 class="mb-1">{{ $video->title }}</h6>
                                                            @if($video->description)
                                                                <small class="text-muted">{{ \Illuminate\Support\Str::limit($video->description, 80) }}</small>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <span class="label theme-bg2 text-white f-12">{{ $video->platform_label }}</span>
                                                            <div><small class="text-muted">{{ \App\Models\Model\SuperAdmin\Video\Video::sourceTypeOptions()[$video->source_type] ?? $video->source_type }}</small></div>
                                                        </td>
                                                        <td>
                                                            @if($video->source_type === 'file')
                                                                <small class="text-muted"><i class="fas fa-file-video"></i> {{ $video->video_file ?? '—' }}</small>
                                                            @elseif($video->video_url)
                                                                <a href="{{ $video->video_url }}" target="_blank" rel="noopener">{{ \Illuminate\Support\Str::limit($video->video_url, 42) }}</a>
                                                            @else
                                                                <span class="text-muted">—</span>
                                                            @endif
                                                        </td>
                                                        <td>@if($video->status=='active')<a href="#!" class="label theme-bg text-white f-12">Active</a>@else<a href="#!" class="label theme-bg2 text-white f-12">Inactive</a>@endif</td>
                                                        <td>
                                                            <a href="{{route('video.edit',$video->id)}}" title="Edit"><i class="fas fa-edit"></i></a>
                                                            <i class="fas fa-trash" data-toggle="modal" data-target="#deleteVideoModal-{{$k}}" style="cursor:pointer;" title="Delete"></i>
                                                            <div class="modal fade" id="deleteVideoModal-{{$k}}" tabindex="-1" role="dialog">
                                                                <div class="modal-dialog" role="document">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h4 class="modal-title" id="defaultModalLabel">Confirm Delete</h4>
                                                                        </div>
                                                                        <div class="modal-body">Are you sure you want to delete <b>{{ $video->title }}</b>?</div>
                                                                        <div class="modal-footer">
                                                                            <a href="{{route('video.destroy',$video->id)}}" class="btn btn-danger">Delete</a>
                                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    @empty
                                                    <tr><td colspan="7" class="text-center text-muted">No videos yet. Click “Add Video” to add your first social video.</td></tr>
                                                    @endforelse
                                                    </tbody>
                                                </table>
                                                @if($videos->hasPages())
                                                    <div class="mt-3 d-flex justify-content-end">
                                                        {{ $videos->links() }}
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
@section('page-specific-scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            $('#sortable').tableDnD({
                onDrop: function (table, row) {
                    $.ajax({method:'POST',url:'{{route('ajax.sortable')}}',data:{ids_order: $.tableDnD.serialize(), orders: '<?php echo $orders; ?>', table: '<?php echo $table; ?>', _token: '{!! csrf_token() !!}'}});
                }
            });
        });
    </script>
@endsection
