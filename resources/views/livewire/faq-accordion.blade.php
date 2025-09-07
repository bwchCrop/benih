<div class="relative mx-auto w-full max-w-xl space-y-4 transition" x-data="{
    activeAccordion: '',
    setActiveAccordion(id) {
        this.activeAccordion = (this.activeAccordion == id) ? '' : id
    }
}">

    {{-- @for ($i = 0; $i < $faq_show; $i++) --}}
    @foreach ($faqs as $faq)
        @if ($loop->index >= $faq_show)
        @break;
    @endif

    <div class="group relative cursor-pointer duration-200 ease-out" wire:key='faq_{{ $faq->id }}'
        x-data="{ id: $id('accordion') }" x-cloak>
        <button
            class="faq-button"
            :class="{
                'text-neutral-800': activeAccordion == id,
                'text-neutral-600 hover:text-neutral-800': activeAccordion != id
            }"
            @click="setActiveAccordion(id)">
            {{-- title --}}
            <span class="text-5xl">
                &#x25cf;
            </span>
            <span>{{ $faq->title }}</span>
            <div class="faq-navigation-position"
                :class="{ 'rotate-90': activeAccordion == id }">
                <img class="max-w-[40px] rotate-180" src="{{ asset('images/icons/arrow-l.png') }}" alt="">
            </div>
        </button>
        <div class="absolute top-0 h-3/4 w-full rounded-tl-[3rem] rounded-tr-[3rem] bg-[#d9dfe8] transition duration-300"
            x-show="activeAccordion==id" x-cloak x-transition>
        </div>
        <div class="rounded-bl-[3rem] rounded-br-[3rem] bg-[#d9dfe8]" x-show="activeAccordion==id" x-collapse
            x-cloak>
            {{-- content --}}
            <div class="prose-sm px-4 py-5 text-sm opacity-70 prose-ol:list-decimal prose-ul:list-disc">
                {!! $faq->content !!}
            </div>
        </div>
    </div>
@endforeach

<div class="dot-spinner mx-auto" wire:loading.block>
    <div class="dot-spinner__dot"></div>
    <div class="dot-spinner__dot"></div>
    <div class="dot-spinner__dot"></div>
    <div class="dot-spinner__dot"></div>
    <div class="dot-spinner__dot"></div>
    <div class="dot-spinner__dot"></div>
    <div class="dot-spinner__dot"></div>
    <div class="dot-spinner__dot"></div>
</div>

{{-- @endfor --}}
@if ($faq_show < $faq->count())
    <button class="bg-woodGoldHigh mx-auto block rounded-full px-4 py-2 text-xl capitalize text-white"
        wire:loading.remove wire:click='load_more'>Load
        More</button>
@endif

</div>
