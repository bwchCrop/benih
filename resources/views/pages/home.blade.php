<x-appLayout>
    <x-bottom-bar />

    {{-- Header Desktop --}}
    <section class="w-full overflow-y-visible mb-12 pt-32 md:mb-28 md:block max-[768px]:hidden" id="home">
        <div class="blaze-slider" id="banner-slider">
            <div class="blaze-container">
                <div class="blaze-track-container">
                    <div class="blaze-track">
                        @foreach($banners as $banner)
                            <a class="w-full" href="{{ $banner->url }}">
                                <x-curator-glider class="w-full h-[90%] object-cover" :media="$banner->featured_image" fallback="thumbnail" width="1280" />
                            </a>
                        @endforeach
                    </div>
                </div>
                <button class="blaze-prev slider-btn absolute left-1 top-1/2 -translate-y-1/2 block scale-50">
                    <img src="{{ asset('images/icons/arrow-l.png') }}" alt="">
                </button>
                <button class="blaze-next slider-btn absolute right-1 top-1/2 -translate-y-1/2 block scale-50">
                    <img class="rotate-180" src="{{ asset('images/icons/arrow-l.png') }}" alt="">
                </button>
            </div>
        </div>
    </section>

    {{-- Header Responsive --}}
    <section class="w-full overflow-y-visible mb-12 pt-32 md:hidden max-[768px]:block" id="home">
        <div class="blaze-slider" id="banner-slider-responsive">
            <div class="blaze-container">
                <div class="blaze-track-container">
                    <div class="blaze-track">
                        @foreach($banners as $banner)
                            <a class="w-full" href="{{ $banner->url }}">
                                <x-curator-glider class="w-full aspect-square object-cover" :media="$banner->image_for_mobile == null ? $banner->featured_image : $banner->image_for_mobile" fallback="thumbnail" width="1280" />
                            </a>
                        @endforeach
                    </div>
                </div>
                <button class="blaze-prev slider-btn absolute left-1 top-1/2 -translate-y-1/2 block w-10 h-10">
                    <img src="{{ asset('images/icons/arrow-l.png') }}" alt="">
                </button>
                <button class="blaze-next slider-btn absolute right-1 top-1/2 -translate-y-1/2 block w-10 h-10">
                    <img class="rotate-180" src="{{ asset('images/icons/arrow-l.png') }}" alt="">
                </button>
            </div>
        </div>
    </section>

    {{-- Services --}}
    <section class="container relative mx-auto my-8 pb-16 scroll-mt-32 overflow-hidden md:scroll-mt-24 max-md:p-4 md:my-16" id="services">
        <div data-aos="fade-right" data-aos-delay="250" class="max-md:hidden">
            <x-curator-glider :media="$settings->service_header_image" fallback="thumbnail" />
        </div>
        <div class="bottom-0 right-1/2 w-11/12 max-md:mx-auto md:absolute md:bottom-0 md:right-16 md:w-1/2">
            <div data-aos="fade-in" data-aos-delay="300" class="pb-4 text-center md:pb-10">
                <h2 class="text-2xl uppercase font-bold md:text-4xl">
                    @if(session('locale') == 'en')
                        {{ $settings->service_title_en }}
                    @elseif(session('locale') == 'id')
                        {{ $settings->service_title_id }}
                    @else
                        {{ $settings->service_title_en }}
                    @endif
                </h2>
                <p class="mt-4">
                    @if(session('locale') == 'en')
                        {{ $settings->service_subtitle_en }}
                    @elseif(session('locale') == 'id')
                        {{ $settings->service_subtitle_id }}
                    @else
                        {{ $settings->service_subtitle_en }}
                    @endif
                </p>
            </div>
            <div class="grid grid-cols-2 text-white max-md:text-xs [&>div:first-of-type]:rounded-tl-[10rem] [&>div:last-of-type]:rounded-br-[10rem]">
                @php

                $item_1 = 'data-aos=fade-down-right data-aos-delay=150';
                $item_2 = 'data-aos=fade-down-left data-aos-delay=250';
                $item_3 = 'data-aos=fade-up-right data-aos-delay=350';
                $item_4 = 'data-aos=fade-up-left data-aos-delay=450';

                $animation = [$item_1, $item_2, $item_3, $item_4];

                @endphp
                @foreach($services as $key => $service)
                    <div {{ $animation[$key] }} class="flex items-center justify-center min-h-[8rem] md:p-12" style="background-color: {{ $service->color }}">
                        <a class="block transform transition-transform hover:scale-[1.1]" href="/services#{{ $service->slug }}">
                            <x-curator-glider class="mx-auto h-6 w-6 md:h-12 md:w-12" :media="$service->image" fallback="thumbnail" />
                            <p class="text-center capitalize mx-auto max-w-[70%] md:max-w-none">{{ $service->text }}</p>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Why --}}
    <section class="bg-[#465266] scroll-mt-20 py-0 overflow-hidden md:py-20 sm:py-0 md:scroll-mt-0" id="why">
        <div class="container relative mx-auto py-16">
            <div data-aos="fade-left" class="bottom-4 right-4 max-md:absolute hidden md:block">
                <x-curator-glider class="ml-auto w-full max-w-[45%] md:max-w-[60%]" :media="$settings->why_image" fallback="thumbnail" width="680" />
            </div>
            <div class="left-0 top-1/2 md:absolute md:max-w-[50%] md:-translate-y-1/2">
                <h2 data-aos="fade-in" class="p-8 text-2xl text-white uppercase font-bold max-md:text-center md:text-4xl md:max-w-[80%] md:pl-16">
                    @if(session('locale') == 'en')
                        {{ $settings->why_title_en }}
                    @elseif(session('locale') == 'id')
                        {{ $settings->why_title_id }}
                    @else
                        {{ $settings->why_title_en }}
                    @endif
                </h2>
                <div data-aos="zoom-in" class="rounded-3xl bg-white p-8 w-[500px] lg:w-auto max-md:mx-auto max-md:w-[90%] md:rounded-[5rem] md:p-16">
                    <div class="prose-base font-lato">
                        @if(session('locale') == 'en')
                            {!! $settings->why_description_en !!}
                        @elseif(session('locale') == 'id')
                            {!! $settings->why_description_id !!}
                        @else
                            {!! $settings->why_description_en !!}
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Doctor --}}
    <section class="overflow-hidden" id="doctors">
        <h1 class="text-center text-2xl font-bold uppercase pt-14 md:text-4xl">
            @if(session('locale') == 'en')
                {{ $settings->doctor_title_en }}
            @elseif(session('locale') == 'id')
                {{ $settings->doctor_title_id }}
            @else
                {{ $settings->doctor_title_en }}
            @endif
        </h1>
        <div class="container relative mx-auto py-20 w-3/4">
            <div class="blaze-slider" id="dr-slider">
                <div class="blaze-container">
                    <div class="blaze-track-container">
                        <div class="blaze-track relative">
                            @foreach ($doctors as $doctor)
                                <div class="group relative cursor-pointer overflow-hidden rounded-[3rem]">
                                    <a href="{{ $settings->doctor_url }}" target="_blank">
                                        <div class="">
                                            <x-curator-glider class="w-full" :media="$doctor->featured_image" fallback="thumbnail" width="300" />
                                        </div>
                                        <div class="bg-woodGoldHigh absolute bottom-0 grid h-2/6 px-3 py-2 w-full origin-bottom scale-y-0 items-center justify-center align-middle opacity-0 transition group-hover:scale-y-100 group-hover:opacity-100">
                                            <div class="text-center text-white">
                                                <p class="font-museoSans text-md">{{ $doctor->name }}</p>
                                                <button class="bg-white text-woodGoldHigh rounded-full text-sm mt-3 py-1 px-2">@lang('menus.meet_our_specialist')</button>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <button class="blaze-prev slider-btn absolute -left-9 top-1/2 -translate-y-1/2 block md:hidden max-md:scale-50 md:-left-6">
                        <img src="{{ asset('images/icons/arrow-l.png') }}" alt="">
                    </button>
                    <button class="blaze-next slider-btn absolute -right-9 top-1/2 -translate-y-1/2 block md:hidden max-md:scale-50 md:-right-6">
                        <img class="rotate-180" src="{{ asset('images/icons/arrow-l.png') }}" alt="">
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- Promotions --}}
    <section class="bg-[#f4f4f4] scroll-mt-24 md:scroll-mt-0" id="promotion">
        <h1 class="text-center text-2xl uppercase font-bold pt-14 md:text-4xl">
            @if(session('locale') == 'en')
                {{ $settings->promotion_title_en }}
            @elseif(session('locale') == 'id')
                {{ $settings->promotion_title_id }}
            @else
                {{ $settings->promotion_title_en }}
            @endif
        </h1>
        <div class="container relative mx-auto gap-4 px-10 py-8 md:px-20 md:py-16">
            <div class="blaze-slider" id="promotion-slider">
                <div class="blaze-container">
                    <div class="blaze-track-container">
                        <div class="blaze-track">
                            @foreach ($promotions as $promotion)
                                <div class="overflow-hidden rounded-[1rem] bg-white">
                                    <div class="">
                                        <x-curator-glider class="w-full" :media="$promotion->image" fallback="thumbnail" width="400" />
                                    </div>
                                    <div class="px-4 py-8 h-[348px] md:h-[295px] lg:h-[375px] xl:h-[295px] flex flex-col justify-between">
                                        <div class="h-14">
                                            <h3 class="font-museoSans font-medium text-base text-ellipsis overflow-hidden h-14">{{ $promotion->title }}</h3>
                                        </div>
                                        <div class="overflow-hidden">
                                            <div class="thumbnail-text">
                                                {!! $promotion->description !!}
                                            </div>
                                        </div>
                                        <div class="text-end text-xs mt-auto">
                                            <x-button route='{{ $settings->promotion_url }}'>
                                                @lang('menus.read_more')
                                            </x-button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <button class="blaze-prev slider-btn absolute left-0 top-1/2 -translate-y-1/2 max-md:scale-50">
                    <img src="{{ asset('images/icons/arrow-l.png') }}" alt="">
                </button>
                <button class="blaze-next slider-btn absolute right-0 top-1/2 -translate-y-1/2 max-md:scale-50">
                    <img class="rotate-180" src="{{ asset('images/icons/arrow-l.png') }}" alt="">
                </button>
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section class="faq mb-28 bg-cover pt-32" id="faq">
        <div class="container relative mx-auto flex items-start justify-center md:min-h-[40rem] max-md:p-4 md:items-center">
            <div class="relative z-10 basis-2/5 max-md:absolute max-md:right-[10%] max-md:top-0 max-md:hidden max-md:w-[35%] md:-mr-24">
                <img data-aos="fade-in" data-aos-anchor-placement="top-bottom" data-aos-offset="300" data-aos-anchor="#promotion" class="w-full" src="{{ asset('images/faq/dr-faq.png') }}" alt="">
                <div class="bg-gradient-white-transparent absolute bottom-0 left-0 h-1/3 w-full"></div>
            </div>

            <div data-aos="fade-right" data-aos-anchor-placement="top-bottom" data-aos-offset="300" data-aos-anchor="#promotion" data-aos-delay="300" class="relative w-full max-w-md">

                <div class="relative overflow-hidden rounded-3xl bg-white shadow-lg md:pl-20">
                    <div class="ml-auto w-full pt-4 max-md:text-center md:w-9/12 md:pb-12 md:pt-6">
                        <h2 class="inline-block text-2xl md:text-4xl font-black uppercase">FAQ</h2>
                    </div>
                    <div class="relative max-w-md">

                        <x-faq-accordion :faqs='$faqs' />

                        <div class="flex justify-end text-end font-lato text-5xl font-bold">
                            <a class="bg-woodGoldHigh inline-block px-6 py-4 capitalize text-white"
                                href="{{ route('faq') }}">
                                <img class="h-6 w-24" src="{{ asset('images/icons/arrow-line-r.svg') }}" alt="" />
                            </a>
                        </div>
                    </div>
                </div>

                <div class="absolute -left-2 -top-6 inline-block h-auto w-1/4 max-md:max-w-[5rem] md:-mb-[20%] md:ml-8 md:w-32">
                    <img src="{{ asset('images/icons/faq-icon.png') }}" alt="">
                </div>
            </div>

        </div>
    </section>

    @if (session('success'))
        <x-alert />
    @endif

</x-appLayout>
