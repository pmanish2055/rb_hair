@extends('layouts.front-end.stitch', ['pagetitle' => $bredcrumb ?? 'Appointment'])
@section('content')
<div class="flex flex-col w-full">
  <section class="w-full bg-surface-container-low px-5 lg:px-margin py-space-xl">
    <div class="max-w-7xl mx-auto flex flex-col gap-space-lg">
      <div class="flex flex-wrap items-center justify-between gap-space-sm">
        <nav class="flex items-center gap-space-xs font-label-md text-label-md uppercase text-on-surface-variant tracking-wider">
          <a class="hover:text-primary transition-colors" href="{{ route('home.index') }}">Home</a>
          <span class="text-outline-variant">/</span>
          <span class="text-primary font-semibold">Book Appointment</span>
        </nav>
        <div class="inline-flex items-center gap-2 bg-surface-container-lowest text-primary px-space-md py-1 rounded-full shadow-sm">
          <span class="w-2 h-2 rounded-full bg-secondary-container animate-pulse"></span>
          <span class="font-label-sm text-label-sm uppercase tracking-widest text-primary font-semibold">Mortdale Boutique Concierge</span>
        </div>
      </div>
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-md items-end">
        <div class="lg:col-span-8">
          <p class="font-label-lg text-label-lg uppercase tracking-widest text-secondary font-semibold mb-2">Bespoke Hair Artistry &amp; Holistic Beauty</p>
          <h1 class="font-headline-xl-mobile lg:text-headline-xl text-primary font-semibold tracking-tight leading-[1.1]">Reserve Your <span class="italic font-normal text-secondary">Sanctuary Experience</span> in Mortdale</h1>
        </div>
        <div class="lg:col-span-4"><p class="font-body-md text-body-md text-on-surface-variant">Select your service, choose your preferred time, and our team will confirm your appointment.</p></div>
      </div>
    </div>
  </section>

  <section class="w-full max-w-7xl mx-auto px-5 lg:px-margin py-space-xl">
    @if (session()->has('message'))
      <div class="mb-6 p-4 rounded-lg bg-surface-container text-primary font-body-md flex items-center gap-2"><span class="material-symbols-outlined">check_circle</span><span>{{ session()->get('message') }}</span></div>
    @endif
    @if (session()->has('error'))
      <div class="mb-6 p-4 rounded-lg bg-red-50 text-red-700 font-body-md flex items-center gap-2"><span class="material-symbols-outlined">error</span><span>{{ session()->get('error') }}</span></div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">
      <div class="lg:col-span-7 bg-surface-container-lowest p-6 md:p-8 rounded-xl shadow-md">
        <div class="mb-6">
          <h5 class="font-headline-sm text-primary font-semibold">Customer Type <span class="text-red-500">*</span></h5>
          <div class="flex gap-4 mt-2">
            <label class="inline-flex items-center gap-2"><input type="radio" name="booking_type" id="new" value="new" checked onclick="yes_booking()" class="text-primary focus:ring-primary"><span>New Customer</span></label>
            <label class="inline-flex items-center gap-2"><input type="radio" name="booking_type" id="old" value="old" onclick="no_booking()" class="text-primary focus:ring-primary"><span>Existing Customer</span></label>
          </div>
          <span class="text-red-600 text-sm block mt-1" data-field="booking_type"></span>
        </div>

        <div id="old_booking_number" style="display:none;" class="mb-6 p-4 bg-surface-container-low rounded-lg">
          <form action="{{ route('book-id.search') }}" method="post">
            {!! csrf_field() !!}
            <label class="block font-label-sm uppercase tracking-wider text-on-surface mb-1">Search By Phone Number</label>
            <div class="flex gap-2">
              <input type="text" class="flex-1 bg-surface px-3 py-2 rounded border-0 focus:ring-2 focus:ring-primary" name="phone_no" placeholder="Enter your phone number" required>
              <button type="submit" class="bg-primary text-on-primary px-4 py-2 rounded font-label-md uppercase">Search</button>
            </div>
          </form>
        </div>

        <form method="post" action="{{ route('book-appointment.mail') }}" id="reserve">
          {!! csrf_field() !!}
          <div id="cust_info">
            <div class="mb-6">
              <h5 class="font-headline-sm text-primary font-semibold mb-3">Customer Information <span class="text-red-500">*</span></h5>
              <div class="space-y-4">
                <div><label for="name" class="block font-label-sm uppercase tracking-wider mb-1">Full Name <span class="text-red-500">*</span></label><input type="text" class="w-full bg-surface-container-low px-4 py-3 rounded-lg border-0 focus:ring-2 focus:ring-primary" id="name" name="name" value="{{ old('name') }}"><span class="text-red-600 text-sm" data-field="name">{{ $errors->first('name') }}</span></div>
                <div><label for="address" class="block font-label-sm uppercase tracking-wider mb-1">Address <span class="text-red-500">*</span></label><input type="text" class="w-full bg-surface-container-low px-4 py-3 rounded-lg border-0 focus:ring-2 focus:ring-primary" id="address" name="address" value="{{ old('address') }}"><span class="text-red-600 text-sm" data-field="address">{{ $errors->first('address') }}</span></div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <div><label for="email" class="block font-label-sm uppercase tracking-wider mb-1">Email <span class="text-red-500">*</span></label><input type="email" class="w-full bg-surface-container-low px-4 py-3 rounded-lg border-0 focus:ring-2 focus:ring-primary" id="email" name="email" value="{{ old('email') }}"><span class="text-red-600 text-sm" data-field="email">{{ $errors->first('email') }}</span></div>
                  <div><label for="number" class="block font-label-sm uppercase tracking-wider mb-1">Contact Number <span class="text-red-500">*</span></label><input type="text" class="w-full bg-surface-container-low px-4 py-3 rounded-lg border-0 focus:ring-2 focus:ring-primary" id="number" name="number" value="{{ old('number') }}"><span class="text-red-600 text-sm" data-field="number">{{ $errors->first('number') }}</span></div>
                </div>
                <div><label for="body_message" class="block font-label-sm uppercase tracking-wider mb-1">Additional Message (Optional)</label><textarea class="w-full bg-surface-container-low px-4 py-3 rounded-lg border-0 focus:ring-2 focus:ring-primary" id="body_message" rows="3" name="body_message">{{ old('body_message') }}</textarea></div>
              </div>
            </div>

            <div class="mb-6">
              <h5 class="font-headline-sm text-primary font-semibold mb-2">Service Selection <span class="text-red-500">*</span></h5>
              <p class="text-sm text-on-surface-variant mb-3">Please select both a main service and its specific type.</p>
              <div class="services-selection bg-surface-container-low p-4 rounded-lg overflow-auto">
                {!! \App\Helpers\TreeHelper::mainAgainCat(
                    $name = 'categories[]',
                    $subname = 'sub_categories[]',
                    $table = 'service_categories',
                    $base_id = 0,
                    $terms = null,
                    $order_by = 'order',
                    $order = 'asc',
                ) !!}
              </div>
              <span class="text-red-600 text-sm" data-field="categories"></span>
              <span class="text-red-600 text-sm" data-field="sub_categories"></span>
            </div>

            <div class="mb-6">
              <h5 class="font-headline-sm text-primary font-semibold mb-3">Appointment Details <span class="text-red-500">*</span></h5>
              <input type="hidden" id="stylist_id" name="stylist" value="11">
              <span class="text-red-600 text-sm" data-field="stylist">{{ $errors->first('stylist') }}</span>

              <div class="mb-4">
                <label for="d_today" class="block font-label-sm uppercase tracking-wider mb-1">Appointment Date <span class="text-red-500">*</span></label>
                <input id="d_today" class="w-full bg-surface-container-low px-4 py-3 rounded-lg border-0 focus:ring-2 focus:ring-primary" data-provide="datepicker" name="booking_date" onchange="getTime(this.value)" placeholder="Select appointment date" value="{{ old('booking_date') }}">
                <span class="text-red-600 text-sm" data-field="booking_date">{{ $errors->first('booking_date') }}</span>
              </div>

              <div class="form-group" id="date-fixed" style="display:none;">
                <label class="block font-label-sm uppercase tracking-wider mb-1">Available Time Slots <span class="text-red-500">*</span></label>
                <div class="time-slots mb-3" id="date-fixed-button"></div>
                <div class="bg-surface-container-low p-4 rounded-lg grid grid-cols-1 md:grid-cols-2 gap-4">
                  <div><label for="result" class="block font-label-sm uppercase tracking-wider mb-1">From:</label><input type="text" id="result" class="w-full bg-surface px-3 py-2 rounded border-0" name="booking_time" readonly value="{{ old('booking_time') }}"><span class="text-red-600 text-sm" data-field="booking_time">{{ $errors->first('booking_time') }}</span></div>
                  <div><label for="booking_time_to" class="block font-label-sm uppercase tracking-wider mb-1">To:</label><input type="text" id="booking_time_to" class="w-full bg-surface px-3 py-2 rounded border-0" name="booking_time_to" readonly value="{{ old('booking_time_to') }}"><span class="text-red-600 text-sm" data-field="booking_time_to">{{ $errors->first('booking_time_to') }}</span></div>
                </div>
              </div>
            </div>

            <div class="text-center pt-2">
              <button type="submit" class="bg-primary text-on-primary hover:bg-primary-container px-space-xl py-space-sm rounded font-label-lg text-label-lg uppercase tracking-wider font-semibold shadow-md transition-all"><span class="material-symbols-outlined text-[18px] align-middle mr-1">calendar_month</span> Book Appointment</button>
            </div>
          </div>
        </form>
      </div>

      <div class="lg:col-span-5 flex flex-col gap-6" id="serv_info">
        <div class="bg-surface-container-lowest rounded-xl shadow-md overflow-hidden min-h-[320px]">
          @if(!empty($site_data->address_2))
            <iframe src="{{ $site_data->address_2 }}" width="100%" height="320" frameborder="0" style="border:0" allowfullscreen loading="lazy"></iframe>
          @endif
        </div>
        <div class="bg-surface-container-lowest rounded-xl shadow-md p-6 text-center">
          <h3 class="font-headline-sm text-primary mb-4">Need Assistance?</h3>
          @if(!empty($site_data->tel_no))
            <div class="mb-3"><a href="tel:{{ preg_replace('/[^0-9+]/','',$site_data->tel_no) }}" class="text-primary font-semibold">{{ $site_data->tel_no }}</a></div>
          @endif
          @if(!empty($site_data->email))
            <div><a href="mailto:{{ $site_data->email }}" class="text-primary font-semibold">{{ $site_data->email }}</a></div>
          @endif
        </div>
      </div>
    </div>
  </section>
</div>
@endsection

@section('page-specific-scripts')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
<script type="text/javascript">
function yes_booking(){ document.getElementById('old_booking_number').style.display='none'; document.getElementById('cust_info').style.display='block'; document.getElementById('serv_info').style.display='block'; }
function no_booking(){ document.getElementById('serv_info').style.display='block'; document.getElementById('cust_info').style.display='none'; document.getElementById('old_booking_number').style.display='block'; }
function getTime(date){ if(date){ document.getElementById('date-fixed').style.display='block'; } else { document.getElementById('date-fixed').style.display='none'; } }
</script>
<script>
document.addEventListener("DOMContentLoaded", function() {
  const reserveForm = document.getElementById('reserve');
  const submitButton = reserveForm ? reserveForm.querySelector('button[type="submit"]') : null;
  function validateForm(event) {
    let isValid = true; let errorMessages = {};
    const requiredFields = {'name':'Customer Full Name is required','address':'Address is required','email':'Email Address is required','number':'Contact Number is required','booking_date':'Appointment Date is required','booking_time':'Booking Time is required','booking_time_to':'Booking End Time is required'};
    const bookingTypeNew = document.getElementById('new'); const bookingTypeOld = document.getElementById('old');
    if (!bookingTypeNew.checked && !bookingTypeOld.checked) { errorMessages['booking_type'] = 'Please select if you are a new customer'; isValid = false; }
    if (bookingTypeNew.checked) {
      Object.keys(requiredFields).forEach(field => { const element = document.getElementsByName(field)[0]; if (element && (!element.value || element.value.trim() === '')) { errorMessages[field] = requiredFields[field]; isValid = false; } });
      const emailField = document.getElementsByName('email')[0];
      if (emailField && emailField.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailField.value)) { errorMessages['email']='Please enter a valid email address'; isValid=false; }
      const numberField = document.getElementsByName('number')[0];
      if (numberField && numberField.value && !/^[0-9\s\+\-\(\)]{8,20}$/.test(numberField.value)) { errorMessages['number']='Please enter a valid phone number'; isValid=false; }
      const bookingDateField = document.getElementsByName('booking_date')[0];
      if (bookingDateField && bookingDateField.value) { const bookingDate=new Date(bookingDateField.value); const today=new Date(); today.setHours(0,0,0,0); if(bookingDate < today){ errorMessages['booking_date']='Appointment date must be today or future date'; isValid=false; } }
    }
    const categoriesChecked = document.querySelectorAll('input[name="categories[]"]:checked');
    const subCategoriesChecked = document.querySelectorAll('input[name="sub_categories[]"]:checked');
    if (categoriesChecked.length === 0) { errorMessages['categories']='Please select at least one service category'; isValid=false; }
    if (subCategoriesChecked.length === 0) { errorMessages['sub_categories']='Please select at least one specific service'; isValid=false; }
    const stylistId = document.getElementById('stylist_id');
    if (!stylistId.value) { errorMessages['stylist']='Please select a stylist'; isValid=false; }
    document.querySelectorAll('.text-red-600[data-field]').forEach(span => span.innerHTML = '');
    Object.keys(errorMessages).forEach(field => { const errorField = document.querySelector(`.text-red-600[data-field="${field}"], .text-danger[data-field="${field}"]`); if (errorField) errorField.innerHTML = errorMessages[field]; });
    if (!isValid) { event.preventDefault(); } else if (submitButton) { submitButton.disabled=true; submitButton.innerHTML='Submitting...'; setTimeout(function(){ submitButton.disabled=false; submitButton.innerHTML='Book Appointment'; }, 10000); }
    return isValid;
  }
  if (typeof $.fn.datepicker !== 'undefined') {
    $('#d_today').datepicker({format:'yyyy-mm-dd', autoclose:true, startDate:new Date(), todayHighlight:true});
  }
  if (reserveForm) reserveForm.addEventListener('submit', validateForm);
});
</script>
@endsection
