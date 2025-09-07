<div class="fixed bottom-0 left-0 h-auto w-full max-w-xs duration-300 ease-out max-md:bottom-1/2 max-md:translate-y-1/2 sm:w-[26rem] sm:px-5 sm:pb-5 md:max-w-max lg:w-full z-50"
    x-data="{
        bannerVisible: false,
        bannerVisibleAfter: 300
    }" x-show="bannerVisible" x-transition:enter="transition ease-out duration-500"
    x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0"
    x-transition:leave="transition ease-in duration-300" x-transition:leave-start="translate-y-0"
    x-transition:leave-end="translate-y-full" x-init="setTimeout(() => { bannerVisible = true }, bannerVisibleAfter);" x-cloak>
    <div
        class="mx-auto flex h-full w-full max-w-4xl flex-col items-center justify-between border-t bg-white p-6 shadow-lg sm:rounded-xl sm:border-0 lg:flex-row lg:p-8">
        <div
            class="flex h-full flex-col items-start pb-6 text-xs text-neutral-600 lg:flex-row lg:items-center lg:space-x-5 lg:pb-0 lg:pr-6">
            <!-- <img class="h-8 w-8 sm:h-12 sm:w-12 lg:h-16 lg:w-16" src="https://cdn-icons-png.flaticon.com/512/9004/9004938.png"> -->
            <div class="pt-6 lg:pt-0">
                <h4 class="mb-1 w-full -translate-y-1 text-xl font-bold leading-none text-neutral-900">
                    @lang('menus.alert.message_sent')
                </h4>
                <p class="">
                    @lang('menus.alert.message_successfully_sent')
                </p>
            </div>
        </div>
        <div class="flex w-full items-end justify-end space-x-3 pl-3 lg:w-auto lg:flex-shrink-0">
            <!-- <button class="focus:shadow-outline inline-flex w-1/2 flex-shrink-0 items-center justify-center rounded-md border-2 border-neutral-950 bg-white px-4 py-2 text-sm font-medium tracking-wide text-neutral-600 transition-colors duration-200 hover:text-neutral-700 focus:outline-none focus:ring-2 focus:ring-neutral-900 focus:ring-offset-2 lg:w-auto" @click="bannerVisible=false; setTimeout(()=>{ bannerVisible = true }, 1000);">
Deny All
</button> -->
            <button
                class="focus:shadow-outline inline-flex w-1/2 flex-shrink-0 items-center justify-center rounded-md border-2 border-neutral-950 bg-neutral-950 px-4 py-2 text-sm font-medium tracking-wide text-white transition-colors duration-200 hover:bg-neutral-900 focus:outline-none focus:ring-2 focus:ring-neutral-900 focus:ring-offset-2 lg:w-auto"
                @click="bannerVisible=false;">
                Ok
            </button>
        </div>
    </div>
</div>
