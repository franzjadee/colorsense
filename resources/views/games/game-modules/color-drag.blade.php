<div x-data="colorMatchGame()" class="w-full p-6 space-y-8 text-center">

    <!-- Start screen -->
    <div x-show="!started" class="space-y-4">
        <h2 class="text-2xl font-semibold">Color Drag</h2>

        <p>Instructions:</p>
        <ul class="text-left max-w-md mx-auto list-disc list-inside text-gray-700">
            <li>A target color will appear.</li>
            <li>Use the sliders to match the color as closely as possible.</li>
            <li>Press submit to see how close you got.</li>
        </ul>

    
    <div class="flex justify-center">
        <button
            @click="window.dispatchEvent(new CustomEvent('play-video', { detail: '/storage/tutorials/color-drag.mp4' }))"
            class="bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-800 mt-4"
        >
            View Tutorial
        </button>
    </div>   

        <button @click="startGame"
            class="bg-green-600 text-white px-6 py-3 rounded hover:bg-green-800 mt-4">
            Start
        </button>
    </div>

    <!-- Game screen -->
    <div x-show="started" class="space-y-8">

        <h2 class="text-xl font-semibold">Match the color</h2>

        <!-- Target + Guess -->
        <div class="flex justify-center gap-10 flex-wrap">

            <div class="flex flex-col items-center">
                <div class="text-sm text-gray-500 mb-2">Target</div>
                <div class="h-24 w-24 flex-none rounded-xl shadow-lg border"
                    :style="`background:${targetColor}`">
                </div>
            </div>

            <div class="flex flex-col items-center">
                <div class="text-sm text-gray-500 mb-2">Your Match</div>
                <div class="h-24 w-24 flex-none rounded-xl shadow-lg border"
                    :style="`background:${currentColor}`">
                </div>
            </div>

        </div>

        <!-- Sliders -->
        <div class="max-w-lg mx-auto space-y-6">

            <div>
                <div class="text-sm font-semibold">Hue</div>
                <input type="range" min="0" max="360"
                    x-model="h"
                    class="w-full">
            </div>

            <div>
                <div class="text-sm font-semibold">Saturation</div>
                <input type="range" min="0" max="100"
                    x-model="s"
                    class="w-full">
            </div>

        </div>

        <!-- Submit -->
        <button @click="submitGuess"
            class="bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-800">
            Submit
        </button>

    </div>

</div>

<!-- UNIVERSAL RESULT MODAL -->
<x-modal name="game-result-modal" :show="false">
    <div class="p-6 text-center" x-data="{ message: '' }"
         x-init="window.addEventListener('set-game-message', e => { message = e.detail })">
        
        <p class="font-semibold text-gray-800 text-lg" x-text="message"></p>

        <div class="mt-4 flex justify-center">
            <button
                @click="$dispatch('close-modal', 'game-result-modal')"
                class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600"
            >
                Close
            </button>
        </div>
    </div>
</x-modal>

<script>
function colorMatchGame(){
    return{
        started:false,
        targetH:0,
        targetS:0,
        h:0,
        s:50,

        startGame(){
            this.started = true
            this.targetH = Math.floor(Math.random()*360)
            this.targetS = Math.floor(Math.random()*60)+40
            this.h = Math.floor(Math.random()*360)
            this.s = 50
        },

        get targetColor(){
            return `hsl(${this.targetH},${this.targetS}%,50%)`
        },

        get currentColor(){
            return `hsl(${this.h},${this.s}%,50%)`
        },

        submitGuess(){
            let hueDiff = Math.abs(this.h - this.targetH)
            hueDiff = Math.min(hueDiff,360-hueDiff)
            let satDiff = Math.abs(this.s - this.targetS)
            let hueScore = hueDiff / 180
            let satScore = satDiff / 100
            let error = (hueScore*0.7) + (satScore*0.3)
            let accuracy = Math.round((1-error)*100)

            let message = `Accuracy: ${accuracy}%`
            if(accuracy > 90) message += " — Excellent match!"
            else if(accuracy > 75) message += " — Very close!"
            else if(accuracy > 50) message += " — Not bad!"
            else message += " — Keep practicing!"

            this.started = false

            window.dispatchEvent(new CustomEvent('set-global-score', { detail: { score: accuracy } }));
            window.dispatchEvent(new CustomEvent('set-game-message',{ detail: message }));
            window.dispatchEvent(new CustomEvent('open-modal',{ detail:'game-result-modal' }));
        }
    }
}

document.addEventListener('alpine:init',()=>{
    Alpine.data('colorMatchGame',colorMatchGame)
})
</script>