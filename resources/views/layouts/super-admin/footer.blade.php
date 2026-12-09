<!-- Required Js -->
<script src="{{asset('resources/super-admin/js/vendor-all.min.js')}}"></script>
<script src="{{asset('resources/super-admin/plugins/bootstrap/js/bootstrap.min.js')}}"></script>
<script src="{{asset('resources/super-admin/js/menu-setting.min.js')}}"></script>
<script src="{{asset('resources/super-admin/js/pcoded.min.js')}}"></script>
<script src="{{asset('resources/super-admin/js/layout-fix.js')}}"></script>
<script src="{{asset('resources/super-admin/js/ui-polish.js')}}"></script>
<!-- amchart js -->
<script src="{{asset('resources/super-admin/plugins/amchart/js/amcharts.js')}}"></script>
<script src="{{asset('resources/super-admin/plugins/amchart/js/gauge.js')}}"></script>
<script src="{{asset('resources/super-admin/plugins/amchart/js/serial.js')}}"></script>
<script src="{{asset('resources/super-admin/plugins/amchart/js/light.js')}}"></script>
<script src="{{asset('resources/super-admin/plugins/amchart/js/pie.min.js')}}"></script>
<script src="{{asset('resources/super-admin/plugins/amchart/js/ammap.min.js')}}"></script>
<script src="{{asset('resources/super-admin/plugins/amchart/js/usaLow.js')}}"></script>
<script src="{{asset('resources/super-admin/plugins/amchart/js/radar.js')}}"></script>
<script src="{{asset('resources/super-admin/plugins/amchart/js/worldLow.js')}}"></script>
<!-- notification Js -->
<script src="{{asset('resources/super-admin/plugins/notification/js/bootstrap-growl.min.js')}}"></script>
<!-- parsley Validation -->
<script src="{{asset('resources/super-admin/plugins/parsleyjs/dist/parsley.min.js')}}"></script>
<!-- dashboard-custom js -->
<script src="{{asset('resources/super-admin/js/pages/dashboard-custom.js')}}"></script>
<!-- ckeditor -->
<script src="{{asset('resources/super-admin/plugins/ckeditor/ckeditor.js')}}" type="text/javascript"></script>
<!--Tag Inputs -->
<script src="{{asset('resources/super-admin/plugins/tagsinput/jquery.tagsinput.min.js')}}"></script>
<!-- light-box -->
<script src="{{asset('resources/super-admin/js/ekko-lightbox.js')}}"></script>
<script src="{{asset('resources/super-admin/js/custom.js')}}"></script>

<script src="{{asset('resources/super-admin/plugins/bootstrap-datetimepicker/js/bootstrap-datepicker.min.js')}}"></script>
<script src="{{asset('resources/super-admin/js/pages/ac-datepicker.js')}}"></script>

<script type="text/javascript">
    $(document).delegate('*[data-toggle="lightbox"]', 'click', function(event) {
        event.preventDefault();
        $(this).ekkoLightbox();
    });
</script>
<script>
    if ($(".tagsinput").length > 0) {
        $('.tagsinput').each(function (e) {
            $(this).tagsInput({
                width : 'auto',
                height: 'auto'
            });
        });
    }
</script>
<script>
    $(function () {
        if (typeof CKEDITOR === 'undefined') return;

        // The .ckeditor textareas are initialized automatically by CKEditor.
        // Only initialize the generic #editor textareas here.
        $('textarea#editor').each(function () {
            if (CKEDITOR.instances[this.id]) return;
            if (this.name && CKEDITOR.instances[this.name]) return;
            CKEDITOR.replace(this.id);
        });

        // Keep editors sized correctly when they live inside Bootstrap tabs
        $(document).on('shown.bs.tab', function () {
            $.each(CKEDITOR.instances, function (id, editor) {
                try { editor.resize('100%', 340); } catch (e) {}
            });
        });
    });
</script>
<script type="text/javascript">
    $("#checkAll").click(function () {
        $('input:checkbox').not(this).prop('checked', this.checked);
    });
</script>
<script>
    $('.dropdown-menu #active').click(function () {
        var ids = $('input[name=id]:checked').map(function()
        {
            return $(this).val();
        }).get();
        var name=$(this).data('id');
        $.ajax({
            method: 'POST',
            url: '{{ route('change.status') }}',
            data: {
                '_token': '{{ csrf_token() }}',
                status:'1',
                name: name,
                id: ids,
            },
            dataType: "json",
            success: function (response) {
                location.reload();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                console.log(errorThrown)
            }
        });
    });
</script>
<script>
    $('.dropdown-menu #deactive').click(function () {
        var ids = $('input[name=id]:checked').map(function()
        {
            return $(this).val();
        }).get();
        var name=$(this).data('id');
        $.ajax({
            method: 'POST',
            url: '{{ route('change.status') }}',
            data: {
                '_token': '{{ csrf_token() }}',
                status:'0',
                name: name,
                id: ids,
            },
            dataType: "json",
            success: function (response) {
                location.reload();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                console.log(errorThrown)
            }
        });
    });
</script>
<script>
    $('.dropdown-menu #delete').click(function () {
        var ids = $('input[name=id]:checked').map(function()
        {
            return $(this).val();
        }).get();
        var name=$(this).data('id')
        $.ajax({
            method: 'POST',
            url: '{{ route('delete.post') }}',
            data: {
                '_token': '{{ csrf_token() }}',
                name:name,
                id: ids,
            },
            dataType: "json",
            success: function (response) {
                location.reload();
            },
            error: function (jqXHR, textStatus, errorThrown) {
                console.log(errorThrown)
            }
        });
    });
    function getBTime(d_today) {
        var timeArray = ["9:30 AM","9:45 AM", "10:00 AM", "10:15 AM","10:30 AM","10:45 AM", "11:00 AM","11:15 AM", "11:30 AM","11:45 AM", "12:00 PM","12:15 PM", "12:30 PM", "12:45 PM", "1:00 PM", "1:15 PM", "1:30 PM", "1:45 PM", "2:00 PM", "2:15 PM","2:30 PM", "2:45 PM","3:00 PM","3:15 PM", "3:30 PM","3:45 PM", "4:00 PM", "4:15 PM","4:30 PM","4:45 PM", "5:00 PM", "5:15 PM", "5:30 PM","5:45 PM",  "6:00 PM", "6:15 PM", "6:30 PM"];
//        $('#reserve,#date').onChange(function () {
        $.ajax({
            method: 'POST',
            url: '{{ route('admin-get-time') }}',
            data: {
                '_token': '{{ csrf_token() }}',
                date: d_today,
            },
            dataType: "json",
            success: function (response) {
                if(response==1){
                    $('#date-fixed-button').empty();
                    $.each(timeArray, function(key, value){
                            $('#date-fixed').show();
                            $('#date-fixed-button').append('<button type="button" class="btn waves-effect btn-sm waves-light btn-outline-success" value = "'+value+'" name="time" onclick="moveNumbers(this.value)">'+value+'</button>');
                        }
                    );
                }
                else if(response==0){
                    $('#date-fixed').hide();
                }
                else {
                    $('#date-fixed-button').empty();
                    $('#date-fixed').show();
                    $.each(timeArray, function(key, value){
                        if (jQuery.inArray(value, response)!== -1) {
                            $('#date-fixed-button').append('<button type="button" class="btn waves-effect btn-sm booked disabled" value = "'+value+'" name="time">'+value+'</button>');
                        }
                        else{
                            $('#date-fixed-button').append('<button type="button" class="btn waves-effect btn-sm waves-light btn-outline-success" value = "'+value+'" name="time" onclick="moveNumbers(this.value)">'+value+'</button>');
                        }
                    });
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                console.log(errorThrown)
            }
        });
//        });
    }
</script>

{{--for sorttable table--}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/TableDnD/0.9.1/jquery.tablednd.js" integrity="sha256-d3rtug+Hg1GZPB7Y/yTcRixO/wlI78+2m08tosoRn7A=" crossorigin="anonymous"></script>
<script>
  // Fix Bootstrap modals inside transformed/overflow containers (backdrop covering modal / unclickable popup)
  $(function () {
    $('.modal').on('show.bs.modal', function () {
      var $modal = $(this);
      if (!$modal.parent().is('body')) {
        $modal.appendTo('body');
      }
    });
  });
</script>
@yield('page-specific-scripts')
<link href="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" rel="stylesheet">
<script src="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
<!-- datatable Js -->
<script src="{{asset('resources/super-admin/plugins/data-tables/js/datatables.min.js')}}"></script>
<script src="{{asset('resources/super-admin/js/pages/tbl-datatable-custom.js')}}"></script>


{!! Toastr::render() !!}

</body>



</html>
