<footer class="text-white" id="footer">
    <div class="bg-[#465266] px-6 py-3 md:px-24 md:py-12">

        {{-- contact --}}
        <div class="container mx-auto flex flex-col justify-evenly scroll-mt-28 py-10 lg:space-x-2 lg:flex-row" id="contact-us">
            <div class="flex-shrink space-y-4 mb-8 lg:mb-0">
                <h3 class="text-2xl uppercase font-bold">
                    @lang('menus.footer.heading.contact_us')
                </h3>

                <ul class="list-none font-lato space-y-3 max-md:order-1 max-md:text-[0.75rem]">

                    <li class="space-x-2">
                        <img class="inline-block h-6 w-6 invert" src="{{ asset('images/icons/footer/whatsapp.png') }}" alt="">
                        <a href="https://wa.me/+6287841699850" target="blank">IVF Konselor</a>
                    </li>
                    <li class="space-x-2">
                        <img class="inline-block h-6 w-6 invert" src="{{ asset('images/icons/footer/whatsapp.png') }}" alt="">
                        <a href="https://wa.me/+6287841699849" target="blank">IVF Admission</a>
                    </li>
                    <li class="space-x-2">
                        <img class="inline-block h-6 w-6" src="{{ asset('images/icons/phone.svg') }}" alt="">
                        <a href="tel:150160">halo Brawijya 150160</a>
                    </li>

                    <li class="space-x-2">
                        <img class="inline-block h-6 w-6" src="{{ asset('images/icons/email.svg') }}" alt="">
                        <a href="mailto:marketing.ivf@rsbrawijayaantasari.com">marketing.ivf@rsbrawijayaantasari.com</a>
                    </li>

                    <li class="space-x-2 flex">
                        <a href="#facebook">
                            <img class="w-8" src="{{ asset('images/icons/footer/facebook.svg') }}" alt="">
                        </a>
                        <a href="https://www.instagram.com/brawijaya.ivf/" target="_blank">
                            <img class="w-8" src="{{ asset('images/icons/footer/instagram.svg') }}" alt="">
                        </a>
                        <a href="#twitter">
                            <img class="w-8" src="{{ asset('images/icons/footer/twitter.svg') }}" alt="">
                        </a>
                    </li>
                </ul>

                <form class="flex flex-col gap-4 text-black max-md:order-3" action="{{ route('storeMessage') }}"
                    method="post">
                    @csrf

                    {!! RecaptchaV3::field('contact') !!}
                    <div class="flex gap-4">
                        <div class="flex-grow">
                            <input class="w-full rounded-xl p-2 px-4 border-none focus:ring-2 focus:ring-woodGoldHigh" type="text" name="name"
                                value="{{ old('name') }}" placeholder="@lang('menus.footer.name')" required>
                            @error('name')
                                <div class="text-red-600">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="flex-grow">
                            <input class="w-full rounded-xl p-2 px-4 border-none focus:ring-2 focus:ring-woodGoldHigh" type="email" name="email"
                                value="{{ old('email') }}" placeholder="@lang('menus.footer.email')" required>
                            @error('email')
                                <div class="text-red-600">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <textarea class="h-full w-full rounded-xl p-2 px-4 border-none focus:ring-2 focus:ring-woodGoldHigh" name="message" placeholder="@lang('menus.footer.message')" rows="4"
                            value="{{ old('message') }}" required></textarea>
                        @error('message')
                            <div class="text-red-600">{{ $message }}</div>
                        @enderror
                    </div>

                    <button
                        class="bg-woodGoldHigh inline-block self-start rounded-full px-4 py-2 capitalize text-white"
                        type="submit">
                        @lang('menus.footer.submit')
                    </button>
                </form>


            </div>

            <div class="lg:w-[350px] max-w-[320px] lg:max-w-none w-full md:max-w-[600px] sm:max-w-[400px]">
                <h3 class="text-2xl uppercase font-bold">
                    @lang('menus.footer.heading.location')
                </h3>
                <div class="outer-map lg:h-[350px] h-[320px] md:h-[600px] sm:h-[400px] mt-4">
                    <div class="inner">
                        <iframe class="flex-shrink w-full h-full" id="s-map"
                            src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d15864.190589552576!2d106.807512!3d-6.257454!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f178154d6131%3A0xe7b8b4d2224dd2ff!2sBrawijaya%20Hospital%20Antasari!5e0!3m2!1sen!2sus!4v1679287884475!5m2!1sen!2sus"
                            height="250" scrolling="no">
                        </iframe>
                    </div>
                </div>
            </div>

            <div class="space-y-4 mt-8 lg:mt-0">
                <h3 class="text-2xl uppercase font-bold">
                    @lang('menus.footer.heading.menu')
                </h3>
                <ul class="list-none font-lato max-md:order-1">
                    <li>
                        <a href="#services">
                            @lang('menus.footer.our_services')
                        </a>
                    </li>
                    <li>
                        <a href="#why">
                            @lang('menus.footer.about_us')
                        </a>
                    </li>
                    <li>
                        <a href="#promotion">
                            @lang('menus.footer.promotions')
                        </a>
                    </li>
                    <li>
                        <a target="blank" href="https://wa.me/+6287841699850">
                            @lang('menus.footer.assessment_test')
                        </a>
                    </li>
                    <li>
                        <a target="blank" href="https://wa.me/+6287841699849">
                            @lang('menus.footer.appointment')
                        </a>
                    </li>
                </ul>
            </div>

            <div class="space-y-4 mt-8 lg:mt-0">
                <h3 class="text-2xl uppercase font-bold">
                    @lang('menus.footer.heading.information')
                </h3>
                <ul class="list-none font-lato max-md:order-1">
                    <li>
                        <a href="#faq">
                            @lang('menus.footer.faq')
                        </a>
                    </li>
                    {{-- <li>
                        <a href="#">
                            @lang('menus.footer.privacy_policy')
                        </a>
                    </li> --}}
                    {{-- <li>
                        <a href="#">
                            @lang('menus.footer.s&k')
                        </a>
                    </li> --}}
                </ul>
            </div>

        </div>

    </div>

    <div class="w-full bg-woodGoldMedium p-4 py-8 text-center font-sans text-white md:py-18">
        <p>Brawijaya Healthcare Group © 2023</p>
    </div>

</footer>
