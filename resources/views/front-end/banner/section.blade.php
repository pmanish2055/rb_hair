@php
    $placementBanners = \App\Models\Model\SuperAdmin\Banner\SectionBanner::activeFor($placement)->get();
@endphp
@if($placementBanners->count())
    <div class="section-banner-wrap">
        <div class="container">
            @foreach($placementBanners as $banner)
                @php
                    $buttonHref = '#';
                    if ($banner->button_link) {
                        $buttonHref = preg_match('~^https?://~i', $banner->button_link)
                            ? $banner->button_link
                            : url($banner->button_link);
                    }
                @endphp
                <div class="section-banner {{ $banner->image ? 'section-banner--image' : '' }}"
                    @if($banner->image)
                        style="background-image:url('{{ asset('uploads/SectionBanner/thumbnail/'.$banner->image) }}')"
                    @endif>
                    <div class="section-banner-overlay"></div>
                    <div class="section-banner-inner">
                        <div class="section-banner-copy">
                            <h2>{{ $banner->title }}</h2>
                            @if($banner->subtitle)
                                <p class="section-banner-sub">{{ $banner->subtitle }}</p>
                            @endif
                            @if($banner->content)
                                <div class="section-banner-text">{!! $banner->content !!}</div>
                            @endif
                        </div>
                        @if($banner->button_text)
                            <a href="{{ $buttonHref }}" class="btn btn-info-gradiant btn-md btn-arrow section-banner-btn">
                                <span>{{ $banner->button_text }}<i class="ti-arrow-right"></i></span>
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif
