@php
    // TEXT => ROUTE
    $navItems = [
        'home' => '/#',
        'our_services' => '/#services',
        'about_us' => '/#why',
        'promotions' => '/#promotion',
        'faq' => '/#faq',
        'contact_us' => '/#contact-us'
    ];
@endphp

<nav class="navbar" x-data="{ open: false, atTop: true }" :class="{ 'shadow': !atTop }" @scroll.window="atTop = (window.screen.width >= 425 && window.pageYOffset > 10) ? false : true">
    <div class="nav-container">
        <div class="nav-toggler-between">
            <div class="nav-toggler-position">
                <!-- Mobile menu button -->
                <button class="nav-toggler" @click="open = ! open" type="button" aria-controls="mobile-menu" aria-expanded="false">
                    <span class="sr-only">Open main menu</span>
                    <!-- Icon when menu is closed.
                        Menu open: "hidden", Menu closed: "block"
                    -->
                    <svg class="block h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    <!-- Icon when menu is open.
                        Menu open: "block", Menu closed: "hidden"
                    -->
                    <svg class="hidden h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="flex flex-1 items-center justify-center align-middle md:items-stretch md:justify-start">
                <div class="flex flex-shrink-0 items-center">
                    <a href="/">
                        <img class="block h-20 w-auto md:hidden" src="{{ asset('images/logo-ivf.png') }}"
                            alt="Brawijaya IVF logo">
                    </a>
                    <a href="/">
                        <img class="hidden h-20 w-auto md:block" src="{{ asset('images/logo-ivf.png') }}"
                            alt="Brawijaya IVF logo">
                    </a>
                </div>
                <div class="hidden items-center justify-between capitalize md:ml-8 md:flex flex-1 flex-wrap" id="nav">
                    <!-- Current: "border-indigo-500 text-gray-900", Default: "border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700" -->
                    <div class="flex items-center space-x-8">
                        @foreach ($navItems as $item => $route)
                            <a class="inline-block items-center border-b-2 border-transparent px-1 pt-1 text-sm font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700"
                                href="{{ $route }}">
                                @lang('menus.'.$item)
                            </a>
                        @endforeach
                    </div>
                    <div class="relative switch my-auto">
                        <input id="language-toggle" class="check-toggle check-toggle-round-flat" type="checkbox" @if(session('locale') == 'id') checked @endif>
                        <label onclick="changeLanguage('{{ session('locale') }}')" for="language-toggle"></label>
                        <span class="on">EN</span>
                        <span class="off">ID</span>
                    </div>
                </div>
            </div>

            <div class="absolute top-1/2 -translate-y-1/2 right-0 switch my-auto visible md:invisible">
                <input id="language-toggle" class="check-toggle check-toggle-round-flat" type="checkbox" @if(session('locale') == 'id') checked @endif>
                <label onclick="changeLanguage('{{ session('locale') }}')" for="language-toggle"></label>
                <span class="on">EN</span>
                <span class="off">ID</span>
            </div>
        </div>
    </div>

    <!-- Mobile menu, show/hide based on menu state. -->
    <div class="md:hidden" id="mobile-menu" x-show="open">
        <div class="space-y-1 pb-4 pt-2 capitalize">
            <!-- Current: "bg-indigo-50 border-indigo-500 text-indigo-700", Default: "border-transparent text-gray-500 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-700" -->
            @foreach ($navItems as $item => $route)
                <a class="block border-l-4 border-transparent py-2 pl-3 pr-4 text-base font-medium text-gray-500 hover:border-gray-300 hover:bg-gray-50 hover:text-gray-700 uppercase"
                    href="{{ $route }}">
                    @lang('menus.'.$item)
                </a>
            @endforeach
        </div>
    </div>
</nav>

@push('scripts')
    <script>
        const changeLanguage = (locale) => {
            if(locale == 'en' || locale == null) {
                window.location.replace("/lang/id");
            } else {
                window.location.replace("/lang/en");
            }
        }
    </script>
@endpush
