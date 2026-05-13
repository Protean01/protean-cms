{{-- Global popup modal — driven by Alpine.js state on <body> --}}
<div
    x-show="popupOpen"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center p-4"
    @click.self="closePopup()">

    {{-- Backdrop --}}
    <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" @click="closePopup()"></div>

    {{-- Modal box --}}
    <div
        x-show="popupOpen"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="relative z-10 w-full bg-white rounded-2xl shadow-2xl overflow-hidden"
        :class="{
            'max-w-2xl': popupType === 'text',
            'max-w-4xl': popupType === 'image',
            'max-w-3xl': popupType === 'video'
        }">

        {{-- Close button --}}
        <button @click="closePopup()" class="absolute top-3 right-3 z-20 w-8 h-8 rounded-full bg-white/90 hover:bg-white shadow flex items-center justify-center text-gray-600 hover:text-gray-900 transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>

        {{-- TEXT popup --}}
        <template x-if="popupType === 'text'">
            <div class="p-8 max-h-[80vh] overflow-y-auto">
                <div class="prose prose-sm max-w-none text-gray-700" x-html="popupContent"></div>
            </div>
        </template>

        {{-- IMAGE gallery popup --}}
        <template x-if="popupType === 'image'">
            <div class="relative bg-black">
                {{-- Main image --}}
                <div class="relative aspect-video">
                    <template x-if="popupImages[popupImageIndex]">
                        <img :src="popupImages[popupImageIndex].url" :alt="popupImages[popupImageIndex].alt ?? ''"
                             class="w-full h-full object-contain">
                    </template>
                </div>

                {{-- Caption --}}
                <template x-if="popupImages[popupImageIndex]?.caption">
                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 px-6 py-4">
                        <p class="text-white text-sm text-center" x-text="popupImages[popupImageIndex].caption"></p>
                    </div>
                </template>

                {{-- Prev/Next --}}
                <template x-if="popupImages.length > 1">
                    <div>
                        <button @click="popupImageIndex = (popupImageIndex - 1 + popupImages.length) % popupImages.length"
                                class="absolute left-2 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/20 hover:bg-white/40 flex items-center justify-center text-white transition-colors">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        </button>
                        <button @click="popupImageIndex = (popupImageIndex + 1) % popupImages.length"
                                class="absolute right-2 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/20 hover:bg-white/40 flex items-center justify-center text-white transition-colors">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </button>
                        {{-- Dot indicators --}}
                        <div class="absolute bottom-12 left-0 right-0 flex justify-center gap-1.5">
                            <template x-for="(img, i) in popupImages" :key="i">
                                <button @click="popupImageIndex = i"
                                        class="w-2 h-2 rounded-full transition-colors"
                                        :class="i === popupImageIndex ? 'bg-white' : 'bg-white/40'"></button>
                            </template>
                        </div>
                    </div>
                </template>
            </div>
        </template>

        {{-- VIDEO popup --}}
        <template x-if="popupType === 'video'">
            <div class="bg-black">
                <div class="aspect-video">
                    <template x-if="popupVideoUrl">
                        <template x-if="popupVideoUrl.includes('youtube') || popupVideoUrl.includes('youtu.be') || popupVideoUrl.includes('vimeo')">
                            <iframe
                                :src="popupVideoUrl.includes('youtu.be')
                                    ? popupVideoUrl.replace('youtu.be/', 'www.youtube.com/embed/') + '?autoplay=1'
                                    : popupVideoUrl.includes('youtube.com/watch')
                                        ? popupVideoUrl.replace('watch?v=', 'embed/') + '?autoplay=1'
                                        : popupVideoUrl"
                                class="w-full h-full"
                                frameborder="0"
                                allow="autoplay; fullscreen"
                                allowfullscreen></iframe>
                        </template>
                        <template x-if="!popupVideoUrl.includes('youtube') && !popupVideoUrl.includes('youtu.be') && !popupVideoUrl.includes('vimeo')">
                            <video :src="popupVideoUrl" controls autoplay class="w-full h-full"></video>
                        </template>
                    </template>
                </div>
            </div>
        </template>

    </div>
</div>
