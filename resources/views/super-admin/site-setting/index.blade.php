@extends('layouts.super-admin.layouts')
@section('page-specific-css')
    <!-- Bootstrap Select Css -->
@stop
@section('content')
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
                                        <h5 class="m-b-10">Site Setting</h5>
                                    </div>
                                    <ul class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{route('superadmin.dashboard')}}"><i class="feather icon-home"></i></a></li>
                                        <li class="breadcrumb-item"><a href="{{route('superadmin.dashboard')}}">Dashboard</a></li>
                                        <li class="breadcrumb-item"><a href="javascript:">Site Setting</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <form method="post" action="{{route('site-setting.update',$siteSetting->id)}}" enctype="multipart/form-data" autocomplete="off" data-parsley-validate novalidate>
                        {!! csrf_field() !!}
                        <div class="main-body">
                            <div class="page-wrapper">
                                <!-- [ Main Content ] start -->
                                <div class="row">
                                    <div class="col-sm-8">
                                        <!-- [ form-element ] start -->
                                        <div class="col-sm-12">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h5>Details</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                           <div class="form-group">
                                                                <label>Title</label>
                                                                <input type="text" class="form-control" name="title" id="title" value="{{ old('title', isset($siteSetting->title) ? $siteSetting->title: '')}}" placeholder="Enter Site Title" parsley-trigger="change" required>
                                                            </div>
                                                            <span class="text-danger">{{ $errors->first('title') }}</span>
                                                            <div class="form-group">
                                                                <label>E-mail</label>
                                                                <input type="email" class="form-control" name="email" id="email" value="{{ old('email', isset($siteSetting->email) ? $siteSetting->email: '')}}" placeholder="Enter Email" parsley-trigger="change" required>
                                                            </div>
                                                            <span class="text-danger">{{ $errors->first('email') }}</span>
                                                            <div class="form-group">
                                                                <label>Second E-mail</label>
                                                                <input type="email" class="form-control" name="email_2" id="email_2" value="{{ old('email_2', isset($siteSetting->email_2) ? $siteSetting->email_2: '')}}" placeholder="Enter Second Email">
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Tel No</label>
                                                                <input type="text" class="form-control" name="tel_no" id="tel_no" value="{{ old('tel_no', isset($siteSetting->tel_no) ? $siteSetting->tel_no: '')}}" placeholder="Enter Telephone Number" parsley-trigger="change" required>
                                                            </div>
                                                            <span class="text-danger">{{ $errors->first('tel_no') }}</span>
                                                            <div class="form-group">
                                                                <label>Second Tel No</label>
                                                                <input type="text" class="form-control" name="tel_no_2" id="tel_no_2" value="{{ old('tel_no_2', isset($siteSetting->tel_no_2) ? $siteSetting->tel_no_2: '')}}" placeholder="Enter Second Telephone Nomber" >
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Mobile No</label>
                                                                <input type="text" class="form-control" name="mobile_no" id="mobile_no" value="{{ old('mobile_no', isset($siteSetting->mobile_no) ? $siteSetting->mobile_no: '')}}" placeholder="Enter Mobile No." >
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Second Mobile No</label>
                                                                <input type="text" class="form-control" name="mobile_no_2" id="mobile_no_2" value="{{ old('mobile_no_2', isset($siteSetting->mobile_no_2) ? $siteSetting->mobile_no_2: '')}}" placeholder="Enter Second Mobile No" >
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Fax</label>
                                                                <input type="text" class="form-control" name="fax" id="fax" value="{{ old('fax', isset($siteSetting->fax) ? $siteSetting->fax: '')}}" placeholder="Enter Fax No.">
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Address</label>
                                                                <input type="text" class="form-control" name="address" id="address" value="{{ old('address', isset($siteSetting->address) ? $siteSetting->address: '')}}" placeholder="Enter Address" parsley-trigger="change" required>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Company Opening Hours</label>
                                                                <input type="text" class="form-control" name="open_hours" id="open_hours" value="{{ old('open_hours', isset($siteSetting->open_hours) ? $siteSetting->open_hours: '')}}" placeholder="Enter Opening Hours">
                                                            </div>
                                                            <span class="text-danger">{{ $errors->first('address') }}</span>
                                                            <div class="form-group">
                                                                <label>Google Map Link</label>
                                                                <input type="text" class="form-control" name="address_2" id="address_2" value="{{ old('address_2', isset($siteSetting->address_2) ? $siteSetting->address_2: '')}}" placeholder="Enter Google Map Link ">
                                                            </div>
                                                            
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="col-sm-12">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h5>Social Links</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label>Facebook</label>
                                                                <input type="text" class="form-control" name="facebook" id="facebook" value="{{ old('facebook', isset($siteSetting->facebook) ? $siteSetting->facebook: '')}}" placeholder="Enter Facebook Link">
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Instagram</label>
                                                                <input type="text" class="form-control" name="instagram" id="instagram" value="{{ old('instagram', isset($siteSetting->instagram) ? $siteSetting->instagram: '')}}" placeholder="Enter Instagram Link">
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Twitter</label>
                                                                <input type="text" class="form-control" name="twitter" id="twitter" value="{{ old('twitter', isset($siteSetting->twitter) ? $siteSetting->twitter: '')}}" placeholder="Enter Twitter Link">
                                                            </div>

                                                            <div class="form-group">
                                                                <label>Skype</label>
                                                                <input type="text" class="form-control" name="skype" id="skype" value="{{ old('skype', isset($siteSetting->skype) ? $siteSetting->skype: '')}}" placeholder="Enter Skype Link">
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Youtube Channel</label>
                                                                <input type="text" class="form-control" name="youtube" id="youtube" value="{{ old('youtube', isset($siteSetting->youtube) ? $siteSetting->youtube: '')}}" placeholder="Enter Youtube Link">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-sm-12">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h5>Footer</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label>Footer Title</label>
                                                                <input type="text" class="form-control" name="footer_title" id="footer_title" value="{{ old('facebook', isset($siteSetting->footer_title) ? $siteSetting->footer_title: '')}}" placeholder="Enter Footer Title">
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Footer Content</label>
                                                                <textarea name="footer_content" id="" rows="8" class="form-control ckeditor" placeholder="Enter Footer content here." parsley-trigger="change">{{ old('footer_content', isset($siteSetting->footer_content) ? $siteSetting->footer_content: '')}}</textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h5>Subscribe</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label>Subscriber Title</label>
                                                                <input type="text" class="form-control" name="subscribe_title" id="subscribe_title" value="{{ old('subscribe_title', isset($siteSetting->subscribe_title) ? $siteSetting->subscribe_title: '')}}" placeholder="Enter Subscribe Title">
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Subscribe Content</label>
                                                                <textarea name="subscribe_content" id="" rows="8" class="form-control ckeditor" placeholder="Enter Footer content here." parsley-trigger="change">{{ old('subscribe_content', isset($siteSetting->subscribe_content) ? $siteSetting->subscribe_content: '')}}</textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h5>Contact Us</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label>Contact Us Title</label>
                                                                <input type="text" class="form-control" name="contact_title" id="contact_title" value="{{ old('contact_title', isset($siteSetting->contact_title) ? $siteSetting->contact_title: '')}}" placeholder="Enter Contact Page Title">
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Contact Us Content</label>
                                                                <textarea name="contact_content" id="" rows="8" class="form-control ckeditor" placeholder="Enter Footer content here." parsley-trigger="change">{{ old('contact_content', isset($siteSetting->contact_content) ? $siteSetting->contact_content: '')}}</textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <!-- [ form-element ] start -->
                                        <div class="col-sm-12">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h5>SEO</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label>Seo Title</label>
                                                                <input type="text" class="form-control" name="seo_title" id="seo_title" value="{{ old('seo_title', isset($siteSetting->seo_title) ? $siteSetting->seo_title: '')}}" placeholder="Enter SEO Title" parsley-trigger="change">
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Seo Keywords</label>
                                                                <input type="text" id="tags" class="tagsinput form-control" name="seo_keywords" value="{{ old('seo_keywords', isset($siteSetting->seo_keywords) ? $siteSetting->seo_keywords: '')}}" placeholder="Enter SEO Keywords" parsley-trigger="change">
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="content">Description</label>
                                                                <textarea name="seo_description" id="seo_description" rows="8" class="form-control" placeholder="Enter SEO Description.">{{ old('seo_description', isset($siteSetting->seo_description) ? $siteSetting->seo_description: '')}}</textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-sm-12">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h5>Upload Images</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="@if(isset($siteSetting->header_logo))col-md-8 @else col-md-12 @endif"><div class="form-group">
                                                                <label>Logo Image</label>
                                                                <div class="custom-file">
                                                                    <input type="file" class="custom-file-input" id="image" name="header_logo" value="{{ old('header_logo', isset($siteSetting->header_logo) ? $siteSetting->header_logo: '')}}">
                                                                    <label class="custom-file-label" for="image">Choose file...</label>
                                                                    <div class="invalid-feedback">Example invalid custom file feedback</div>
                                                                </div>
                                                                <span class="text-danger">{{ $errors->first('header_logo') }}</span>
                                                            </div></div>
                                                        @if(isset($siteSetting->header_logo))
                                                            <div class="col-md-4">
                                                                <div class="image-trap">
                                                                    <div class="custom-control custom-checkbox select-1">
                                                                        <input type="checkbox" class="custom-control-input" id="customCheck"  name="delete_image" value="delete_image">
                                                                        <label class="custom-control-label" for="customCheck" title="Check for delete this image"></label>
                                                                    </div>
                                                                    <a href="{{asset('uploads/Settings/thumbnail/'.$siteSetting->header_logo)}}" data-toggle="lightbox" data-gallery="multiimages" data-title="" class=" img-responsive">
                                                                        <img class="img-thumbnail image_list"  src="{{asset('uploads/Settings/thumbnail/'.$siteSetting->header_logo)}}" alt="activity-user">
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div class="row">
                                                        <div class="@if(isset($siteSetting->fav_icon))col-md-8 @else col-md-12 @endif"><div class="form-group">
                                                                <label>FavIcon Image</label>
                                                                <div class="custom-file">
                                                                    <input type="file" class="custom-file-input" id="fav_icon" name="fav_icon" value="{{ old('fav_icon', isset($siteSetting->fav_icon) ? $siteSetting->fav_icon: '')}}">
                                                                    <label class="custom-file-label" for="image">Choose file...</label>
                                                                    <div class="invalid-feedback">Example invalid custom file feedback</div>
                                                                </div>
                                                                <span class="text-danger">{{ $errors->first('fav_icon') }}</span>
                                                            </div></div>
                                                        @if(isset($siteSetting->fav_icon))
                                                            <div class="col-md-4">
                                                                <div class="image-trap">
                                                                    <div class="custom-control custom-checkbox select-1">
                                                                        <input type="checkbox" class="custom-control-input" id="customCheck"  name="delete_image_2" value="delete_image_2">
                                                                        <label class="custom-control-label" for="customCheck" title="Check for delete this image"></label>
                                                                    </div>
                                                                    <a href="{{asset('uploads/Settings/thumbnail/'.$siteSetting->fav_icon)}}" data-toggle="lightbox" data-gallery="multiimages" data-title="" class=" img-responsive">
                                                                        <img class="img-thumbnail image_list"  src="{{asset('uploads/Settings/thumbnail/'.$siteSetting->fav_icon)}}" alt="activity-user">
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div class="form-group">
                                                                <label>Cetificate Title</label>
                                                                <input type="text" class="form-control" name="cert_title" id="cert_title" value="{{ old('cert_title', isset($siteSetting->cert_title) ? $siteSetting->cert_title: '')}}" placeholder="Enter Certification Title" parsley-trigger="change">
                                                            </div>
                                                    <div class="row">
                                                                <div class="@if(isset($siteSetting->image))col-md-8 @else col-md-12 @endif"><div class="form-group">
                                                                        <label>Certified Image</label>
                                                                        <div class="custom-file">
                                                                            <input type="file" class="custom-file-input" id="image" name="image" value="{{ old('image', isset($siteSetting->image) ? $siteSetting->image: '')}}" @if(!isset($siteSetting->image))required @endif>
                                                                            <label class="custom-file-label" for="image">Choose file...</label>
                                                                            <div class="invalid-feedback">Example invalid custom file feedback</div>
                                                                        </div>
                                                                        <span class="text-danger">{{ $errors->first('image') }}</span>
                                                                    </div></div>
                                                                @if(isset($siteSetting->image))
                                                                    <div class="col-md-4">
                                                                        <div class="image-trap">
                                                                            <a href="{{asset('uploads/Settings/thumbnail/'.$siteSetting->image)}}" data-toggle="lightbox" data-gallery="multiimages" data-title="" class=" img-responsive">
                                                                                <img class="img-thumbnail image_list"  src="{{asset('uploads/Settings/thumbnail/'.$siteSetting->image)}}" alt="activity-user">
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-sm-12">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h5>Upload Brochure</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="@if(isset($siteSetting->brochure))col-md-8 @else col-md-12 @endif"><div class="form-group">
                                                                <label>Brochure File</label>
                                                                <div class="custom-file">
                                                                    <input type="file" class="custom-file-input" id="image" name="brochure" value="{{ old('brochure', isset($siteSetting->brochure) ? $siteSetting->brochure: '')}}">
                                                                    <label class="custom-file-label" for="image">Choose file...</label>
                                                                    <div class="invalid-feedback">Example invalid custom file feedback</div>
                                                                </div>
                                                                <span class="text-danger">{{ $errors->first('brochure') }}</span>
                                                            </div></div>
                                                        @if(isset($siteSetting->brochure))
                                                            <div class="col-md-4">
                                                                <div class="image-trap">
                                                                    <div class="custom-control custom-checkbox select-1">
                                                                        <input type="checkbox" class="custom-control-input" id="customCheck"  name="delete_img" value="delete_img">
                                                                        <label class="custom-control-label" for="customCheck" title="Check for delete this image"></label>
                                                                    </div>
                                                                    <a href="{{asset('uploads/Settings/thumbnail/'.$siteSetting->brochure)}}" data-toggle="lightbox" data-gallery="multiimages" data-title="" class=" img-responsive">
                                                                        <img class="img-thumbnail image_list"  src="{{asset('uploads/Settings/thumbnail/'.$siteSetting->brochure)}}" alt="activity-user">
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-sm-12">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h5>Action</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"></i> Update</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div >
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('page-specific-scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            $('form').parsley();
        });
    </script>
@endsection
