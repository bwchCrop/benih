<x-appLayout>
    <section
        class="relative mt-32 w-full overflow-x-clip overflow-y-visible bg-[#465266] bg-cover max-md:h-fit md:mt-32">
        <div class="container relative z-10 mx-auto px-4 py-10 sm:px-6 lg:px-8">
            <div class="text-white md:max-w-screen-md">
                <h2 class="mb-8 text-2xl leading-tight uppercase font-bold md:text-4xl">{{ $settings->title }}</h2>
                <div class="prose-base space-y-4 font-lato">
                    @if(session('locale') == 'en')
                        {!! $settings->description_en !!}
                    @elseif(session('locale') == 'id')
                        {!! $settings->description_id !!}
                    @else
                        {!! $settings->description_en !!}
                    @endif
                </div>
            </div>
        </div>

        <div class="absolute inset-0 overflow-hidden md:overflow-visible" aria-hidden="true">
            <div class="w-full md:w-[40vw] absolute -right-28 md:top-10 top-20 ">
                <img class="w-full" src="{{ asset('images/faq/faq-merged_tn.png') }}" alt="">
            <div class="absolute inset-0 bg-[#465266] opacity-80 block md:hidden">
        </div>
    </section>

    <section class="my-20 max-md:px-5">

        <livewire:faq-accordion>

    </section>
</x-appLayout>
