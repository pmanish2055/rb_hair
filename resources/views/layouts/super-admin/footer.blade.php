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

<style>
.media-preview-wrap{position:relative;display:inline-block;}
.media-remove-btn,.upload-preview-remove{position:absolute;top:6px;right:6px;width:30px;height:30px;border-radius:50%;background:rgba(220,53,69,.95);color:#fff;border:2px solid #fff;font-size:19px;line-height:1;cursor:pointer;z-index:20;box-shadow:0 2px 8px rgba(0,0,0,.35);padding:0;}
.media-remove-btn:hover,.upload-preview-remove:hover{background:#c82333;}
</style>
<script>
(function () {
    var ENTITY_MAP = {'homepage-sections':'homepage-section','section-banner':'section-banner','banner':'banner','video':'video','product':'product','team':'team','testimonial':'testimonial','service':'service','user':'user','page':'page','blog':'blog','career':'career','destination':'destination','product-category':'product-category','service-category':'service-category','albums':'albums'};
    var FIELD_ALIASES = {'video': {'remove_video': 'video_file'}};

    function injectForForm(form) {
        var action = form.getAttribute('action') || '';
        var m = action.match(/\/super-admin\/([a-z\-]+)\/(\d+)\/(update|store)/);
        if (!m) return;
        var entity = ENTITY_MAP[m[1]];
        if (!entity) return;
        var id = m[2];
        var claimedWraps = [];
        form.querySelectorAll('input[name^="remove_"]').forEach(function (cb) {
            var field = (FIELD_ALIASES[entity] && FIELD_ALIASES[entity][cb.name]) || cb.name.replace(/^remove_/, '');
            var wrap = null;
            var node = cb;
            for (var i = 0; i < 6 && node.parentElement; i++) {
                node = node.parentElement;
                var previews = node.querySelectorAll('img.img-thumbnail, img.image_list, video');
                for (var j = 0; j < previews.length; j++) {
                    var cand = previews[j].closest('.image-trap') || previews[j].parentElement;
                    if (cand && claimedWraps.indexOf(cand) === -1 && !cand.querySelector('.media-remove-btn')) { wrap = cand; break; }
                }
                if (wrap) break;
                if (node.tagName === 'FORM') break;
            }
            if (!wrap) return;
            claimedWraps.push(wrap);
            wrap.classList.add('media-preview-wrap');
            if (window.getComputedStyle(wrap).position === 'static') wrap.style.position = 'relative';
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'media-remove-btn';
            btn.innerHTML = '&times;';
            btn.title = 'Remove media';
            btn.setAttribute('aria-label', 'Remove media');
            btn.dataset.entity = entity;
            btn.dataset.id = id;
            btn.dataset.field = field;
            wrap.appendChild(btn);
            var holder = cb.closest('.custom-control') || cb;
            var label = holder.querySelector ? holder.querySelector('label') : null;
            holder.remove();
            if (label && label.isConnected) label.remove();
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('form').forEach(injectForForm);
        document.addEventListener('click', function (e) {
            var btn = e.target.closest ? e.target.closest('.media-remove-btn') : null;
            if (!btn) return;
            if (!btn.dataset.entity || !btn.dataset.id || !btn.dataset.field) return;
            e.preventDefault();
            if (!window.confirm('Remove this media? The file will be kept if other sections still use it.')) return;
            var tokenEl = document.querySelector('meta[name="csrf-token"]');
            var token = tokenEl ? tokenEl.getAttribute('content') : '';
            btn.disabled = true;
            fetch('/super-admin/media/remove', {
                method: 'POST',
                credentials: 'same-origin',
                headers: {'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8', 'X-Requested-With': 'XMLHttpRequest'},
                body: new URLSearchParams({entity: btn.dataset.entity, id: btn.dataset.id, field: btn.dataset.field, _token: token})
            }).then(function (r) { return r.json(); }).then(function (res) {
                if (res && res.success) {
                    var wrap = btn.closest('.media-preview-wrap') || btn.parentElement;
                    var group = wrap ? wrap.closest('.form-group') : null;
                    if (group) group.remove(); else if (wrap) wrap.remove();
                } else {
                    btn.disabled = false;
                    alert((res && res.message) || 'Could not remove media.');
                }
            }).catch(function () {
                btn.disabled = false;
                alert('Could not remove media.');
            });
        });
    });
})();
</script>

<script>
(function () {
    var PREVIEW_NAMES = ['image', 'mobile_image', 'thumbnail', 'video', 'bgimage', 'header_logo', 'footer_logo', 'fav_icon'];

    function isPreviewable(input) {
        var name = input.getAttribute('name') || '';
        var accept = input.getAttribute('accept') || '';
        return PREVIEW_NAMES.indexOf(name) !== -1 || accept.indexOf('image') !== -1 || accept.indexOf('video') !== -1;
    }

    function clearPreview(box) {
        var media = box.querySelector('img, video');
        if (media && media.src && media.src.indexOf('blob:') === 0) {
            URL.revokeObjectURL(media.src);
        }
        box.remove();
    }

    document.addEventListener('change', function (e) {
        var input = e.target;
        if (!input || input.type !== 'file' || !isPreviewable(input)) return;

        var holder = input.closest('.form-group') || input.parentElement;
        if (!holder) return;

        var old = holder.querySelector(':scope > .upload-preview');
        if (old) clearPreview(old);
        if (!input.files || !input.files.length) return;

        var file = input.files[0];
        var url = URL.createObjectURL(file);
        var box = document.createElement('div');
        box.className = 'upload-preview media-preview-wrap';
        box.style.cssText = 'position:relative;display:inline-block;margin-top:8px;max-width:320px;';

        var el;
        if (file.type.indexOf('video') === 0) {
            el = document.createElement('video');
            el.controls = true;
            el.muted = true;
            el.playsInline = true;
            el.style.cssText = 'width:100%;max-height:220px;border-radius:8px;background:#000;';
        } else {
            el = document.createElement('img');
            el.alt = 'Selected media preview';
            el.style.cssText = 'width:100%;max-height:220px;object-fit:cover;border-radius:8px;';
        }
        el.src = url;

        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'upload-preview-remove';
        btn.innerHTML = '&times;';
        btn.title = 'Clear selected file';
        btn.setAttribute('aria-label', 'Clear selected file');
        btn.addEventListener('click', function (ev) {
            ev.preventDefault();
            input.value = '';
            clearPreview(box);
            var wrap = input.closest('.custom-file');
            var lbl = wrap ? wrap.querySelector('.custom-file-label') : null;
            if (lbl) lbl.textContent = 'Choose file...';
        });

        box.appendChild(el);
        box.appendChild(btn);
        holder.appendChild(box);
    });
})();
</script>

</body>



</html>
