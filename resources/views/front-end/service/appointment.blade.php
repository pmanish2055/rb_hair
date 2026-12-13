@extends('layouts.front-end.stitch', ['pagetitle' => $bredcrumb ?? 'Appointment'])
@section('content')
@php
  $phone = $site_data->tel_no ?? '(02) 8065 4661';
  $phoneHref = $phone ? 'tel:' . preg_replace('/[^0-9+]/', '', $phone) : '#';
  $hours = $site_data->open_hours ?? 'Monday – Sunday: 9:30 AM – 6:30 PM';
@endphp
<div class="flex flex-col w-full">
  <!-- Page Header -->
  <section class="w-full py-12 lg:py-16 bg-surface-container-low border-b border-surface-container-highest">
    <div class="max-w-7xl mx-auto px-6 md:px-10">
      <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-3" style="font-family:'Poppins',sans-serif;">RB Hair &amp; Beauty Lounge</span>
      <h1 class="font-headline-xl text-[40px] sm:text-[48px] lg:text-[56px] leading-[1.1] text-primary font-semibold mb-4" style="font-family:'El Messiri',sans-serif;">Book Appointment</h1>
      <div class="flex flex-wrap gap-x-6 gap-y-2 text-[14px] text-on-surface-variant" style="font-family:'Poppins',sans-serif;">
        <span class="inline-flex items-center gap-2"><span class="material-symbols-outlined text-primary text-[18px]">schedule</span>{{ $hours }}</span>
        @if($phone)<a class="inline-flex items-center gap-2 text-primary font-semibold hover:underline" href="{{ $phoneHref }}"><span class="material-symbols-outlined text-[18px]">call</span>{{ $phone }}</a>@endif
      </div>
    </div>
  </section>

  <section class="max-w-7xl mx-auto px-6 md:px-10 py-14 lg:py-20">
    @if(session()->has('message'))
      <div class="mb-6 p-4 rounded-lg bg-surface-container border border-primary/10 text-primary font-medium flex items-center gap-2"><span class="material-symbols-outlined text-primary-container">check_circle</span><span>{{ session()->get('message') }}</span></div>
    @endif
    @if(session()->has('error'))
      <div class="mb-6 p-4 rounded-lg bg-red-50 border border-red-200 text-red-700 font-medium"><span>{{ session()->get('error') }}</span></div>
    @endif

    <div class="mb-6 flex flex-wrap items-center gap-3 text-[14px]">
      <span class="text-on-surface-variant">Already have a booking ID?</span>
      <button type="button" onclick="document.getElementById('old-booking-wrap').classList.toggle('hidden')" class="text-primary font-semibold underline underline-offset-2">Find my booking</button>
    </div>
    <div id="old-booking-wrap" class="hidden mb-8 bg-surface-container-lowest rounded-2xl border border-surface-container-highest shadow-sm p-6 max-w-xl">
      <form action="{{ route('book-id.search') }}" method="post" class="flex flex-col sm:flex-row gap-3 items-end">
        {!! csrf_field() !!}
        <div class="flex-1 w-full">
          <label class="block text-[13px] font-semibold text-on-surface mb-2" for="phone_no">Booking Phone Number</label>
          <input type="text" id="phone_no" name="phone_no" class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] focus:border-primary focus:outline-none" placeholder="Enter phone number">
        </div>
        <button type="submit" class="bg-primary text-on-primary hover:bg-primary-container px-6 py-3 rounded-lg text-[13px] uppercase tracking-wider font-semibold">Search</button>
      </form>
    </div>

    <form method="post" action="{{ route('book-appointment.mail') }}" id="reserve">
      {!! csrf_field() !!}
      <input type="hidden" name="booking_type" value="new">
      <input type="hidden" id="stylist" name="stylist" value="{{ old('stylist', optional($stafs->first())->id) }}">
      <input type="hidden" id="stylist_id" value="{{ old('stylist', optional($stafs->first())->id) }}">

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
        <div class="lg:col-span-8 space-y-8">

          <!-- Step 1: Service -->
          <div class="bg-surface-container-lowest p-8 rounded-2xl border border-surface-container-highest shadow-sm">
            <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-1">Step 01</span>
            <h2 class="font-headline-md text-[28px] text-primary font-semibold mb-2">Choose a Service</h2>
            <div class="text-[14px] text-on-surface-variant mb-2 space-y-1">
              <p><span class="font-semibold text-primary">1.</span> Tick a <strong>main service</strong> (e.g. Hair Treatment).</p>
              <p><span class="font-semibold text-primary">2.</span> Then tick the <strong>specific service</strong> that appears below it (e.g. Keratin Treatment).</p>
            </div>
            <p id="service-help" class="text-[13px] text-secondary font-medium mb-5">Select at least one main service and one specific service.</p>
            <div class="services-selection bg-surface-container-low p-4 sm:p-5 rounded-xl border border-surface-container-highest overflow-auto max-h-[480px]">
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
            <span class="text-red-600 text-sm block mt-2" data-field="categories">{{ $errors->first('categories') }}</span>
            <span class="text-red-600 text-sm block" data-field="sub_categories">{{ $errors->first('sub_categories') }}</span>
          </div>

          <!-- Step 2: Stylist -->
          <div class="bg-surface-container-lowest p-8 rounded-2xl border border-surface-container-highest shadow-sm">
            <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-1">Step 02</span>
            <h2 class="font-headline-md text-[28px] text-primary font-semibold mb-6">Choose Your Stylist</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4" id="stylistCards">
              @forelse($stafs as $i => $staf)
                @php $checked = old('stylist') ? (old('stylist') == $staf->id) : ($i === 0); @endphp
                <label class="stylist-card p-5 rounded-xl border {{ $checked ? 'border-2 border-primary bg-surface-container-low' : 'border-outline-variant' }} hover:border-primary cursor-pointer flex items-center gap-3 transition-colors">
                  <input class="text-primary focus:ring-primary" name="stylist_pick" type="radio" value="{{ $staf->id }}" {{ $checked ? 'checked' : '' }} onchange="pickStylist(this)">
                  <div>
                    <span class="font-semibold text-[16px] text-on-surface block">{{ $staf->name ?? ($staf->first_name.' '.$staf->last_name) }}</span>
                    <span class="text-[13px] text-on-surface-variant">Professional Stylist</span>
                  </div>
                </label>
              @empty
                <p class="text-on-surface-variant">No stylists available right now. Please call us.</p>
              @endforelse
            </div>
            <span class="text-red-600 text-sm block mt-2" data-field="stylist">{{ $errors->first('stylist') }}</span>
          </div>

          <!-- Step 3: Date & Time -->
          <div class="bg-surface-container-lowest p-8 rounded-2xl border border-surface-container-highest shadow-sm">
            <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-1">Step 03</span>
            <h2 class="font-headline-md text-[28px] text-primary font-semibold mb-6">Pick a Day &amp; Time</h2>
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-start">
              <div class="md:col-span-5">
                <label class="block text-[13px] font-semibold text-on-surface mb-2" for="d_today">Preferred Date <span class="text-red-500">*</span></label>
                <input id="d_today" type="date" min="{{ date('Y-m-d') }}" class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] text-on-surface focus:border-primary focus:outline-none cursor-pointer" name="booking_date" onclick="try{this.showPicker()}catch(e){}" onfocus="try{this.showPicker()}catch(e){}" onchange="getTime(this.value); document.getElementById('sumDate').textContent=this.value||'—';" value="{{ old('booking_date') }}">
                <span class="text-red-600 text-sm block mt-1" data-field="booking_date">{{ $errors->first('booking_date') }}</span>
              </div>
              <div class="md:col-span-7">
                <label class="block text-[13px] font-semibold text-on-surface mb-2">Available Times <span class="text-red-500">*</span></label>
                <div id="date-fixed" style="display:none;">
                  <div class="time-slots mb-3 flex flex-wrap gap-2" id="date-fixed-button">
                    @foreach(($appointment_time ?? []) as $time)
                      @php $tval = $time->time ?? $time->title ?? ''; @endphp
                      @if($tval)
                        <button type="button" class="time-pill py-2.5 px-3 rounded-lg border border-outline-variant text-on-surface-variant hover:border-primary text-[14px] font-medium transition-colors" data-time="{{ $tval }}" onclick="selectTimeSlot(this)">{{ $tval }}</button>
                      @endif
                    @endforeach
                  </div>
                </div>
                <div class="bg-surface-container-low p-4 rounded-lg grid grid-cols-1 sm:grid-cols-2 gap-4 border border-surface-container-highest">
                  <div>
                    <label for="result" class="block text-[13px] font-semibold text-on-surface mb-2">From</label>
                    <input type="text" id="result" class="w-full bg-surface-container-lowest border border-outline-variant rounded-lg px-3 py-2.5 text-[15px]" name="booking_time" readonly value="{{ old('booking_time') }}" placeholder="Select time">
                    <span class="text-red-600 text-sm block mt-1" data-field="booking_time">{{ $errors->first('booking_time') }}</span>
                  </div>
                  <div>
                    <label for="booking_time_to" class="block text-[13px] font-semibold text-on-surface mb-2">To</label>
                    <input type="text" id="booking_time_to" class="w-full bg-surface-container-lowest border border-outline-variant rounded-lg px-3 py-2.5 text-[15px]" name="booking_time_to" readonly value="{{ old('booking_time_to') }}" placeholder="Auto-calculated">
                    <span class="text-red-600 text-sm block mt-1" data-field="booking_time_to">{{ $errors->first('booking_time_to') }}</span>
                  </div>
                </div>
                <p class="text-[12px] text-on-surface-variant mt-2">Select a date, then pick a start time. End time is calculated from selected services.</p>
              </div>
            </div>
          </div>

          <!-- Step 4: Details -->
          <div class="bg-surface-container-lowest p-8 rounded-2xl border border-surface-container-highest shadow-sm">
            <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-1">Step 04</span>
            <h2 class="font-headline-md text-[28px] text-primary font-semibold mb-6">Your Contact Details</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-5">
              <div>
                <label class="block text-[13px] font-semibold text-on-surface mb-2" for="name">Full Name <span class="text-red-500">*</span></label>
                <input class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] text-on-surface focus:border-primary focus:outline-none" id="name" name="name" value="{{ old('name') }}" placeholder="Your full name" type="text">
                <span class="text-red-600 text-sm" data-field="name">{{ $errors->first('name') }}</span>
              </div>
              <div>
                <label class="block text-[13px] font-semibold text-on-surface mb-2" for="number">Mobile Number <span class="text-red-500">*</span></label>
                <input class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] text-on-surface focus:border-primary focus:outline-none" id="number" name="number" value="{{ old('number') }}" placeholder="0400 000 000" type="text">
                <span class="text-red-600 text-sm" data-field="number">{{ $errors->first('number') }}</span>
              </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-5">
              <div>
                <label class="block text-[13px] font-semibold text-on-surface mb-2" for="email">Email Address <span class="text-red-500">*</span></label>
                <input class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] text-on-surface focus:border-primary focus:outline-none" id="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" type="email">
                <span class="text-red-600 text-sm" data-field="email">{{ $errors->first('email') }}</span>
              </div>
              <div>
                <label class="block text-[13px] font-semibold text-on-surface mb-2" for="address">Address <span class="text-red-500">*</span></label>
                <input class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] text-on-surface focus:border-primary focus:outline-none" id="address" name="address" value="{{ old('address') }}" placeholder="Your suburb/city" type="text">
                <span class="text-red-600 text-sm" data-field="address">{{ $errors->first('address') }}</span>
              </div>
            </div>
            <div class="mb-5">
              <label class="block text-[13px] font-semibold text-on-surface mb-2" for="body_message">Anything We Should Know? (Optional)</label>
              <textarea class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] text-on-surface focus:border-primary focus:outline-none" id="body_message" name="body_message" placeholder="Share any hair goals, inspiration notes, or allergies..." rows="3">{{ old('body_message') }}</textarea>
            </div>
            <div>
              <label class="block text-[13px] font-semibold text-on-surface mb-2" for="captcha">Verification Code *</label>
              @include('front-end.partials.captcha')
              <div class="mt-2"><input type="text" id="captcha" name="captcha" class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] text-on-surface focus:border-primary focus:outline-none" placeholder="Enter the code above" autocomplete="off"></div>
              <span class="text-red-600 text-sm">{{ $errors->first('captcha') }}</span>
            </div>
          </div>
        </div>

        <!-- Right: Sticky Summary -->
        <div class="lg:col-span-4">
          <div class="bg-surface-container-lowest p-8 rounded-2xl border border-surface-container-highest shadow-sm sticky top-28">
            <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-2">Your Booking</span>
            <h3 class="font-headline-md text-[26px] text-primary font-semibold mb-6">Appointment Summary</h3>
            <div class="space-y-4 text-[15px] border-b border-surface-container-highest pb-6 mb-6">
              <div class="flex justify-between gap-4"><span class="text-on-surface-variant">Stylist</span><span class="font-semibold text-on-surface text-right" id="sumStylist">{{ optional($stafs->first())->name ?? '—' }}</span></div>
              <div class="flex justify-between gap-4"><span class="text-on-surface-variant">Date</span><span class="font-semibold text-on-surface" id="sumDate">{{ old('booking_date', '—') }}</span></div>
              <div class="flex justify-between gap-4"><span class="text-on-surface-variant">Time</span><span class="font-semibold text-on-surface" id="sumTime">{{ old('booking_time', '—') }}</span></div>
              <div class="flex justify-between gap-4"><span class="text-on-surface-variant">Ends</span><span class="font-semibold text-on-surface" id="sumEnd">{{ old('booking_time_to', '—') }}</span></div>
              @if(!empty($paymentEnabled))
                <div class="flex justify-between gap-4 pt-4 border-t border-surface-container-highest">
                  <span class="text-on-surface-variant">Booking deposit</span>
                  <span class="font-semibold text-primary">{{ $paymentCurrency }} {{ number_format($paymentDeposit, 2) }}</span>
                </div>
              @endif
            </div>
            <button class="w-full bg-primary text-on-primary hover:bg-primary-container py-4 text-[13px] uppercase tracking-wider font-semibold transition-colors rounded-lg shadow-sm" type="submit">Request Appointment</button>
            @if(!empty($paymentEnabled))
              <p class="mt-3 text-[12px] leading-relaxed text-on-surface-variant">After requesting your appointment, you can pay the deposit securely by card on the next step.</p>
            @endif
            <div class="mt-6 pt-5 border-t border-surface-container-highest space-y-2 text-[13px] text-on-surface-variant">
              @if(!empty($paymentEnabled))
                <p class="flex items-center gap-2"><span class="material-symbols-outlined text-primary text-[18px]">lock</span> Secure card payment powered by Stripe</p>
              @else
                <p class="flex items-center gap-2"><span class="material-symbols-outlined text-primary text-[18px]">check_circle</span> No upfront payment required</p>
              @endif
              <p class="flex items-center gap-2"><span class="material-symbols-outlined text-primary text-[18px]">check_circle</span> Free changes up to 24 hours before</p>
            </div>
            <div class="mt-6 pt-5 border-t border-surface-container-highest">
              <p class="text-[13px] text-on-surface-variant mb-2">Need help?</p>
              @if(!empty($site_data->tel_no))<p><a class="text-primary font-semibold" href="{{ $phoneHref }}">{{ $site_data->tel_no }}</a></p>@endif
              @if(!empty($site_data->email))<p class="mt-1"><a class="text-primary text-[14px]" href="mailto:{{ $site_data->email }}">{{ $site_data->email }}</a></p>@endif
            </div>
          </div>
        </div>
      </div>
    </form>
  </section>
</div>
@endsection

@section('page-specific-scripts')
<style>
  .services-selection ul{list-style:none !important;margin:0 !important;padding:0 !important;}
  .services-selection > ul > li{margin:0 0 10px 0 !important;padding:14px 16px;background:#fff;border:1px solid #d4e7da;border-radius:12px;list-style:none !important;}
  .services-selection > ul > li:last-child{margin-bottom:0 !important;}
  .services-selection input[type="checkbox"]{width:18px;height:18px;min-width:18px;accent-color:#0F9948;vertical-align:middle;margin:0 10px 0 0;cursor:pointer;flex-shrink:0;}
  .services-selection label{font-weight:600;color:#292D29;cursor:pointer;margin:0;display:inline;vertical-align:middle;font-size:15px;line-height:1.4;}
  .services-selection .multi-collapse{display:none;visibility:visible !important;margin-top:12px;padding:12px 14px;border-top:1px dashed #bec9c0;background:#f4fbf7;border-radius:10px;}
  .services-selection .multi-collapse.show{display:block;visibility:visible !important;}
  .services-selection .multi-collapse ul{padding:0 !important;margin:0 !important;}
  .services-selection .multi-collapse ul li{display:flex !important;align-items:flex-start;gap:0;padding:9px 0;border-bottom:1px solid #e3efe8;list-style:none !important;margin:0 !important;}
  .services-selection .multi-collapse ul li:last-child{border-bottom:none;padding-bottom:2px;}
  .services-selection .multi-collapse label{font-weight:500;font-size:14px;color:#3f4942;line-height:1.45;display:inline;}
  .services-selection .mainSer:checked + label{color:#145C39;}
  .services-selection .subSer:checked + label{color:#145C39;font-weight:600;}
  .services-selection .service-sub-hint{display:block;font-size:12px;color:#6f7a71;margin:0 0 10px 0;font-weight:500;}
  @media (max-width:640px){.services-selection > ul > li{padding:12px;}.services-selection .multi-collapse{padding:10px;}}
</style>
<script type="text/javascript">
function getTime(date){ if(date){ document.getElementById('date-fixed').style.display='block'; } else { document.getElementById('date-fixed').style.display='none'; } }
function pickStylist(input){
  document.querySelectorAll('.stylist-card').forEach(function(c){ c.classList.remove('border-2','border-primary','bg-surface-container-low'); c.classList.add('border','border-outline-variant'); });
  var card = input.closest('.stylist-card');
  card.classList.remove('border','border-outline-variant'); card.classList.add('border-2','border-primary','bg-surface-container-low');
  document.getElementById('stylist').value = input.value;
  document.getElementById('stylist_id').value = input.value;
  var nameEl = card.querySelector('.font-semibold');
  document.getElementById('sumStylist').textContent = nameEl ? nameEl.textContent.trim() : '—';
}
function selectTimeSlot(btn){
  document.querySelectorAll('.time-pill').forEach(function(p){ p.classList.remove('border-2','border-primary','bg-surface-container-low','text-primary','font-semibold'); p.classList.add('border','border-outline-variant','text-on-surface-variant','font-medium'); });
  btn.classList.remove('border','border-outline-variant','text-on-surface-variant','font-medium');
  btn.classList.add('border-2','border-primary','bg-surface-container-low','text-primary','font-semibold');
  var t = btn.getAttribute('data-time');
  document.getElementById('result').value = t;
  document.getElementById('sumTime').textContent = t || '—';
  computeEndTime();
}
function computeEndTime(){
  var time = document.getElementById('result').value;
  var ids = [];
  document.querySelectorAll('input[name="sub_categories[]"]:checked').forEach(function(cb){ ids.push(cb.value); });
  if(!time || ids.length === 0){ return; }
  var params = new URLSearchParams();
  params.append('time', time);
  ids.forEach(function(id){ params.append('service_id[]', id); });
  fetch('{{ route("appointment.getTimeTo") }}?' + params.toString(), { headers: { 'X-Requested-With':'XMLHttpRequest','Accept':'application/json' }})
    .then(function(r){ return r.json(); })
    .then(function(end){ if(end){ document.getElementById('booking_time_to').value = end; document.getElementById('sumEnd').textContent = end; } })
    .catch(function(){ /* leave manual/empty */ });
}
document.addEventListener('change', function(e){
  if(e.target && e.target.name === 'sub_categories[]'){
    // auto-check parent main category when a specific service is selected
    if(e.target.checked){
      var panel = e.target.closest('.multi-collapse');
      if(panel){
        var li = panel.closest('li');
        var main = li ? li.querySelector('input.mainSer') : null;
        if(main && !main.checked) main.checked = true;
      }
    }
    computeEndTime();
    syncServiceHint();
  }
});

function syncServiceCollapses(){
  document.querySelectorAll('.services-selection .mainSer').forEach(function(cb){
    var targetSel = cb.getAttribute('href') || cb.getAttribute('data-bs-target');
    if(!targetSel) {
      // fallback: find next sibling collapse
      var li = cb.closest('li');
      var panel = li ? li.querySelector('.multi-collapse') : null;
    } else {
      var panel = document.querySelector(targetSel);
    }
    if(!panel) {
      var li2 = cb.closest('li');
      panel = li2 ? li2.querySelector('.multi-collapse') : null;
    }
    if(!panel) return;
    if(cb.checked){
      panel.classList.add('show');
      panel.style.display = 'block';
      if(!panel.querySelector('.service-sub-hint')){
        var hint=document.createElement('span');
        hint.className='service-sub-hint';
        hint.textContent='Now select the specific service below:';
        panel.insertBefore(hint, panel.firstChild);
      }
    } else {
      panel.classList.remove('show');
      panel.style.display = 'none';
    }
  });
}
function syncServiceHint(){
  var cats = document.querySelectorAll('input[name="categories[]"]:checked').length;
  var subs = document.querySelectorAll('input[name="sub_categories[]"]:checked').length;
  var help = document.getElementById('service-help');
  if(!help) return;
  if(cats > 0 && subs === 0){
    help.textContent = 'Main service selected. Now tick the specific service below it.';
    help.className = 'text-[13px] text-red-600 font-medium mb-5';
  } else if(cats > 0 && subs > 0){
    help.textContent = 'Service selected.';
    help.className = 'text-[13px] text-primary font-medium mb-5';
  } else {
    help.textContent = 'You must select at least one main service and one specific service.';
    help.className = 'text-[13px] text-secondary font-medium mb-5';
  }
}
function handleMainServiceChange(target){
  if(!target || !target.classList || !target.classList.contains('mainSer')) return;
  // if main category unchecked, uncheck its specific services
  if(!target.checked){
    var li = target.closest('li');
    if(li){ li.querySelectorAll('input.subSer').forEach(function(cb){ cb.checked = false; }); }
  }
  syncServiceCollapses();
  syncServiceHint();
}
document.addEventListener('change', function(e){ handleMainServiceChange(e.target); });
document.addEventListener('click', function(e){
  var t = e.target;
  if(t && t.classList && t.classList.contains('mainSer')) { setTimeout(function(){ syncServiceCollapses(); syncServiceHint(); }, 10); }
});
// add hint to all sub-service panels
function addSubHints(){
  document.querySelectorAll('.services-selection .multi-collapse').forEach(function(panel){
    if(!panel.querySelector('.service-sub-hint')){
      var hint=document.createElement('span');
      hint.className='service-sub-hint';
      hint.textContent='Select specific service:';
      panel.insertBefore(hint, panel.firstChild);
    }
  });
}
// initial state (for old() restore)
document.addEventListener('DOMContentLoaded', function(){ addSubHints(); syncServiceCollapses(); syncServiceHint(); });
addSubHints(); syncServiceCollapses(); syncServiceHint();
</script>
<script>
document.addEventListener("DOMContentLoaded", function() {
  const reserveForm = document.getElementById('reserve');
  const submitButton = reserveForm ? reserveForm.querySelector('button[type="submit"]') : null;
  function validateForm(event) {
    let isValid = true; let errorMessages = {};
    const requiredFields = {'name':'Full name is required','address':'Address is required','email':'Email address is required','number':'Mobile number is required','booking_date':'Appointment date is required','booking_time':'Booking time is required','booking_time_to':'Booking end time is required'};
    Object.keys(requiredFields).forEach(field => { const element = document.getElementsByName(field)[0]; if (element && (!element.value || element.value.trim() === '')) { errorMessages[field] = requiredFields[field]; isValid = false; } });
    const emailField = document.getElementsByName('email')[0];
    if (emailField && emailField.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailField.value)) { errorMessages['email']='Please enter a valid email address'; isValid=false; }
    const numberField = document.getElementsByName('number')[0];
    if (numberField && numberField.value && !/^[0-9\s\+\-\(\)]{8,20}$/.test(numberField.value)) { errorMessages['number']='Please enter a valid phone number'; isValid=false; }
    const categoriesChecked = document.querySelectorAll('input[name="categories[]"]:checked');
    const subCategoriesChecked = document.querySelectorAll('input[name="sub_categories[]"]:checked');
    if (categoriesChecked.length === 0) { errorMessages['categories']='Please select at least one service category'; isValid=false; }
    if (subCategoriesChecked.length === 0) { errorMessages['sub_categories']='Please select at least one specific service'; isValid=false; }
    const stylistId = document.getElementById('stylist');
    if (!stylistId.value) { errorMessages['stylist']='Please select a stylist'; isValid=false; }
    document.querySelectorAll('.text-red-600[data-field]').forEach(span => span.innerHTML = '');
    Object.keys(errorMessages).forEach(field => { const errorField = document.querySelector('.text-red-600[data-field="'+field+'"]'); if (errorField) errorField.innerHTML = errorMessages[field]; });
    if (!isValid) { event.preventDefault(); const firstErr = document.querySelector('.text-red-600[data-field]:not(:empty)'); if(firstErr){ firstErr.scrollIntoView({behavior:'smooth', block:'center'}); } }
    else if (submitButton) { submitButton.disabled=true; submitButton.innerHTML='Submitting...'; setTimeout(function(){ submitButton.disabled=false; submitButton.innerHTML='Request Appointment'; }, 10000); }
    return isValid;
  }
  // Native date input is used (type=date) for reliable calendar display.
  var d=document.getElementById('d_today'); if(d && d.value){ document.getElementById('date-fixed').style.display='block'; }
  var bt=document.getElementById('result'); var btt=document.getElementById('booking_time_to');
  if(bt) bt.addEventListener('change', function(){ document.getElementById('sumTime').textContent = bt.value || '—'; });
  if(btt) btt.addEventListener('change', function(){ document.getElementById('sumEnd').textContent = btt.value || '—'; });
  // also watch for programmatic value sets
  setInterval(function(){ var v=document.getElementById('result').value; var v2=document.getElementById('booking_time_to').value; if(v) document.getElementById('sumTime').textContent=v; if(v2) document.getElementById('sumEnd').textContent=v2; }, 800);
  if (reserveForm) reserveForm.addEventListener('submit', validateForm);
});
</script>
@endsection
