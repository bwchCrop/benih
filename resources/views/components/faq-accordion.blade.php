@props(['faqs' => []])
<div class="relative mx-auto w-full max-w-md transition" x-data="{
    activeAccordion: '',
    setActiveAccordion(id) {
        this.activeAccordion = (this.activeAccordion == id) ? '' : id
    }
}">

    @foreach ($faqs as $faq)
        <div class="group cursor-pointer rounded-md border bg-white font-lato duration-200 ease-out border-none"
            x-data="{ id: $id('accordion') }"
            :class="{
                'border-neutral-200/60 text-neutral-800': activeAccordion ==
                    id,
                'border-transparent text-neutral-600 hover:text-neutral-800': activeAccordion != id
            }"
            x-cloak>
            <button class="flex w-full select-none items-center justify-between px-5 py-4 text-left font-semibold"
                @click="setActiveAccordion(id)">
                {{-- title --}}
                <span>{{ $faq->title }}</span>
                <div class="relative flex max-h-4 max-w-[1rem] items-center justify-center duration-300 ease-out"
                    :class="{ 'rotate-90': activeAccordion == id }">
                    <img class="w-full -rotate-90" src="{{ asset('images/icons/arrow-line-d.svg') }}" alt="">
                </div>
            </button>
            <div x-show="activeAccordion==id" x-collapse x-cloak>
                {{-- content --}}
                <div class="prose-sm p-5 pt-0 opacity-70 prose-ol:list-decimal prose-ul:list-disc">
                    {!! $faq->content !!}
                </div>
            </div>
        </div>
    @endforeach

</div>
