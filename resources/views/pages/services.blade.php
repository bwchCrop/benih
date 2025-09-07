<x-appLayout>
    <div x-data="tab">
        <section
            class="mt-32 w-full overflow-x-clip overflow-y-visible bg-[#2d3b4f] py-12 max-md:h-fit md:mt-32">
            <div class="container relative text-center z-10 mx-auto px-4 sm:px-6 lg:px-8">
                <h1 class="text-white text-3xl uppercase">@lang('menus.faq_page.our_services')</h1>
            </div>
        </section>
        <section class="flex flex-col space-y-4 md:space-y-0 md:justify-evenly md:flex-row bg-[#465266] px-4 py-8">
            @foreach($services as $service)
                <a @click="changeTab('{{ $service->slug }}')" class="tab-nav" :class="{ 'active' : currentTab == '{{ $service->slug }}' }" href="#{{ $service->slug }}" >{{ $service->text }}</a>
            @endforeach
        </section>

        @foreach($services as $service)
            <section x-show="currentTab === '{{ $service->slug }}'" class="prose max-w-full my-20 px-6 md:px-14" x-transition:enter.duration.800ms>
                <h2 class="text-center text-3xl mb-6" x-transition.delay.200ms>{{ $service->text }}</h2>
                <div class="mb-8" x-transition.delay.300ms id="setting">{!! $service->description !!}</div>
                <div class="services-content" x-transition.delay.400ms class="mt-12">{!! $service->content !!}</div>
            </section>
        @endforeach

    </div>
    @push('scripts')
        <script>
            let slug;
            let locationURL = location.hash;

            if(locationURL == undefined || locationURL == null || locationURL == '') {
                slug = '{{ $services[0]->slug }}';
            } else {
                slug = locationURL.replace('#', '');
            }

            document.addEventListener('alpine:init', () => {

                Alpine.data('tab', () => ({
                    currentTab: slug,

                    changeTab(target){
                        this.currentTab = target;
                    }
                }))
            })
        </script>
    @endpush
</x-appLayout>



