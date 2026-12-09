@extends('layouts.front-end.stitch', ['pagetitle' => $bredcrumb ?? 'Appointment'])
@section('content')
@php
  $phone = $site_data->tel_no ?? '(02) 8065 4661';
  $phoneHref = $phone ? 'tel:' . preg_replace('/[^0-9+]/', '', $phone) : '#';
@endphp
<div class="flex flex-col w-full">
  <section class="w-full py-14 lg:py-16 bg-surface-container-low border-b border-surface-container-highest">
    <div class="max-w-7xl mx-auto px-6 md:px-10">
      <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-2">Returning Client</span>
      <h1 class="font-headline-xl text-[44px] lg:text-[52px] leading-[1.12] text-primary font-semibold mb-3">{{ $bredcrumb ?? 'Book Your Appointment' }}</h1>
      <p class="text-[17px] leading-[1.7] text-on-surface-variant max-w-2xl">Confirm your details and choose a new appointment time.</p>
    </div>
  </section>

  <section class="max-w-7xl mx-auto px-6 md:px-10 py-14 lg:py-20 w-full">
    @if(session()->has('message'))
      <div class="mb-6 p-4 rounded-lg bg-surface-container border border-primary/10 text-primary font-medium flex items-center gap-2"><span class="material-symbols-outlined text-primary-container">check_circle</span><span>{{ session()->get('message') }}</span></div>
    @endif
    @if(session()->has('error'))
      <div class="mb-6 p-4 rounded-lg bg-red-50 border border-red-200 text-red-700 font-medium"><span>{{ session()->get('error') }}</span></div>
    @endif

    @if($searched_book_id)
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
        <div class="lg:col-span-7">
          <form method="post" action="{{ route('book-appointment.mail') }}" class="space-y-6 bg-surface-container-lowest rounded-2xl border border-surface-container-highest shadow-sm p-8" id="reserve">
            {!! csrf_field() !!}
            <div>
              <h2 class="font-headline-md text-[28px] text-primary font-semibold mb-1">Customer Information</h2>
              <p class="text-[13px] text-secondary">* indicates required</p>
            </div>
            <div>
              <label class="block text-[13px] font-semibold text-on-surface mb-2">Customer Type</label>
              <input type="text" class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] text-on-surface" name="booking_type" value="old" readonly>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
              <div><label class="block text-[13px] font-semibold text-on-surface mb-2">Full Name</label><input type="text" class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] focus:border-primary focus:outline-none" name="name" value="{{ $searched_book_id->name }}"></div>
              <div><label class="block text-[13px] font-semibold text-on-surface mb-2">Address</label><input type="text" class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] focus:border-primary focus:outline-none" name="address" value="{{ $searched_book_id->address }}"></div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
              <div><label class="block text-[13px] font-semibold text-on-surface mb-2">Email Address</label><input type="email" class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] focus:border-primary focus:outline-none" name="email" value="{{ $searched_book_id->email }}"></div>
              <div><label class="block text-[13px] font-semibold text-on-surface mb-2">Contact No.</label><input type="text" class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] focus:border-primary focus:outline-none" name="number" value="{{ $searched_book_id->phone }}"></div>
            </div>
            <div><label class="block text-[13px] font-semibold text-on-surface mb-2">Date of Birth</label><input type="date" class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] focus:border-primary focus:outline-none" name="dob" value="{{ $searched_book_id->dob }}"></div>
            <div><label class="block text-[13px] font-semibold text-on-surface mb-2">Message (If Any)</label><textarea class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] focus:border-primary focus:outline-none min-h-[120px]" rows="4" name="body_message">{{ $searched_book_id->comments }}</textarea></div>

            <div class="pt-2">
              <h2 class="font-headline-md text-[28px] text-primary font-semibold mb-4">Appointment Information <span class="text-red-500">*</span></h2>
              <div class="space-y-5">
                <div>
                  <label class="block text-[13px] font-semibold text-on-surface mb-2">Appointment Date <span class="text-red-500">*</span></label>
                  <input id="d_today" type="date" min="{{ date('Y-m-d') }}" class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] focus:border-primary focus:outline-none" name="booking_date" onchange="getTime(this.value)">
                  <span class="text-red-600 text-sm block mt-1">{{ $errors->first('booking_date') }}</span>
                </div>
                <div id="date-fixed" style="display:none;">
                  <label class="block text-[13px] font-semibold text-on-surface mb-2">Available Time <span class="text-red-500">*</span></label>
                  <div class="flex flex-wrap gap-2 mb-3" id="date-fixed-button"></div>
                  <label class="block text-[13px] font-semibold text-on-surface mb-2">Selected Time</label>
                  <input type="text" id="result" class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px]" name="booking_time" readonly>
                </div>
                <div>
                  <label class="block text-[13px] font-semibold text-on-surface mb-2">Choose Services</label>
                  <p class="text-[13px] text-on-surface-variant mb-3">Please select the main service as well as its specific type.</p>
                  <div class="bg-surface-container-low p-4 rounded-xl border border-surface-container-highest overflow-auto max-h-[420px]">
                    {!! \App\Helpers\TreeHelper::mainCat($name = 'categories[]', $subname = 'sub_categories[]', $table = 'service_categories', $base_id = 0, $terms = null, $order_by = 'order', $order = 'asc') !!}
                  </div>
                </div>
              </div>
            </div>
            <button type="submit" class="bg-primary text-on-primary hover:bg-primary-container px-8 py-4 text-[13px] uppercase tracking-wider font-semibold rounded-lg shadow-sm transition-colors">Get Appointed</button>
          </form>
        </div>
        <div class="lg:col-span-5 space-y-6">
          @if(!empty($site_data->address_2))
            <div class="rounded-2xl overflow-hidden border border-surface-container-highest shadow-sm bg-surface-container-low min-h-[360px]">
              <iframe src="{{ $site_data->address_2 }}" width="100%" height="420" style="border:0;display:block;" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
          @endif
          <div class="bg-primary text-white rounded-2xl p-8 text-center shadow-sm">
            <p class="text-[13px] uppercase tracking-widest text-white/70 mb-2">Need Assistance</p>
            <a href="{{ $phoneHref }}" class="text-[28px] font-semibold text-white hover:text-primary-fixed transition-colors">{{ $phone }}</a>
          </div>
        </div>
      </div>
    @else
      <div class="max-w-2xl bg-surface-container-lowest rounded-2xl border border-surface-container-highest shadow-sm p-8">
        <h2 class="font-headline-md text-[28px] text-primary font-semibold mb-3">Booking not found</h2>
        <p class="text-[16px] text-on-surface-variant mb-6">Sorry, this number ({{ $book_no ?? '' }}) is incorrect or not available. Please check and try again, or make a new booking.</p>
        <form action="{{ route('book-id.search') }}" method="post" class="flex flex-col sm:flex-row gap-3 items-end mb-6">
          {!! csrf_field() !!}
          <div class="flex-1 w-full">
            <label class="block text-[13px] font-semibold text-on-surface mb-2">Search your phone number</label>
            <input type="text" class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] focus:border-primary focus:outline-none" name="phone_no" placeholder="Enter your phone number" required>
          </div>
          <button type="submit" class="bg-primary text-on-primary hover:bg-primary-container px-6 py-3 rounded-lg text-[13px] uppercase tracking-wider font-semibold">Search</button>
        </form>
        <a href="{{ route('appointment') }}" class="inline-flex items-center gap-2 text-primary font-semibold hover:underline">Make a new booking <span class="material-symbols-outlined text-[18px]">arrow_forward</span></a>
      </div>
    @endif
  </section>
</div>
@endsection
