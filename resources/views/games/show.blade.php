<x-app-layout>

<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ $game->title }}
    </h2>
</x-slot>

<div class="max-w-7xl mx-auto">

    <div class="my-5">
        <a href="{{ url()->previous() }}"
           class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">
            &larr; Back
        </a>
    </div>

    <!-- Game -->
    <div x-data="gameWrapper()" class="bg-white p-6 rounded-lg shadow text-center space-y-6">
        @includeIf('games.game-modules.' . $game->key)
    </div>

</div>

<x-modal name="video-modal" :show="false">
    <div class="p-4" x-data="videoPlayer()" x-init="init()">
        <div
            class="p-4"
            @click.away="$dispatch('close-modal', 'video-modal')"
        >
            <video
                x-ref="videoPlayer"
                :src="videoUrl"
                class="w-full rounded"
                controls
                autoplay
                muted
                onvolumechange="this.volume = 0; this.muted = true;"
            ></video>
        </div>
    </div>
</x-modal>

{{-- Test Result Modal --}}
<x-modal name="test-result-modal" :show="false">

<div class="p-6"
     x-data="testResult(@js($game->key), @js($game->type))"
     x-init="init()"
>

    <template x-if="result">
        <div class="space-y-3 text-gray-800">

            <p class="text-lg font-semibold">
                Result: <span x-text="result.vision"></span>
            </p>

            <p x-show="result.error !== undefined">
                Score: <span x-text="result.error"></span>
            </p>

            <div x-show="result.error !== undefined" class="flex justify-center mt-8">
                <canvas id="d15Canvas" width="420" height="420"></canvas>
            </div>

            <p x-show="result.correct !== undefined">
                Correct: <span x-text="result.correct"></span>
            </p>

            <p x-show="result.total !== undefined">
                Plates Tested: <span x-text="result.total"></span>
            </p>

            <p class="text-sm text-gray-500 pt-2">
                This test is only a screening tool and does not replace a professional eye exam.
            </p>

        </div>
    </template>


    <div class="mt-6 flex justify-center gap-4">

        <button
            @click="$dispatch('close-modal','test-result-modal')"
            class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600"
        >
            Close
        </button>

    </div>

</div>

</x-modal>

<div
    x-data="toastSystem()"
    x-on:toast.window="show($event.detail)"
    class="fixed bottom-24 left-1/2 -translate-x-1/2 flex flex-col items-center space-y-2"
>

<template x-for="toast in toasts" :key="toast.id">

    <div
        x-show="toast.visible"
        x-transition.opacity.duration.500ms
        class="flex items-center gap-3 px-4 py-3 rounded-lg shadow-lg text-white"
        :class="{
            'bg-green-600': toast.type === 'success',
            'bg-red-600': toast.type === 'error',
            'bg-blue-600': toast.type === 'info',
            'bg-yellow-500': toast.type === 'warning'
        }"
    >
        <span x-text="toast.message"></span>
    </div>

</template>

</div>

<script>
    window.isAuthenticated = {{ auth()->check() ? 'true' : 'false' }};
</script>


<script>

function testResult(gameKey, gameType) {

    return {

        result: null,
        uploading: false,
        gameKey,
        gameType,

        init() {
            window.addEventListener('set-test-result', e => {

                if (this.uploading || this.result) return

                this.result = e.detail

                if (window.isAuthenticated) {
                    this.upload()
                }
            })
        },

        upload() {

            this.uploading = true

            fetch(`/games/${this.gameKey}/save-score`, {
                method:'POST',
                headers:{
                    'Content-Type':'application/json',
                    'X-CSRF-TOKEN':'{{ csrf_token() }}'
                },
                body:JSON.stringify({
                    score: this.result?.error ?? window.latestScore ?? 0,
                    data: this.result 
                })
            })
            .then(r => r.json())
            .then(() => toast('Test results uploaded successfully!','success'))
            .catch(() => toast('Upload failed','error'))
            .finally(() => this.uploading = false)

        }

    }
}

function videoPlayer() {
    return {
        videoUrl: null,

        init() {
            // Listen for the event to play a video
            window.addEventListener('play-video', (event) => {
                this.videoUrl = event.detail;

                // Open the modal
                window.dispatchEvent(new CustomEvent('open-modal', {
                    detail: 'video-modal'
                }));

                // Play the video after DOM updates
                this.$nextTick(() => {
                    this.$refs.videoPlayer.play();
                });
            });
        }
    }
}

function toastSystem(){

    return {

        toasts:[],

        show(data){

            const id = Date.now()

            this.toasts.push({
                id,
                message: data.message,
                type: data.type ?? "success",
                visible: true
            })

            setTimeout(()=> this.remove(id),3000)

        },

        remove(id){
            this.toasts = this.toasts.filter(t => t.id !== id)
        }

    }

}

function toast(message,type="success"){

    window.dispatchEvent(
        new CustomEvent('toast',{detail:{message,type}})
    )

}

function gameWrapper(){
    return { init(){} }
}

document.addEventListener('alpine:init', () => {
    Alpine.data('gameWrapper', gameWrapper)
})
</script>

</x-app-layout>