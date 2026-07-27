<div x-data="colorMatchGame()" class="space-y-4 max-w-md mx-auto">

    <!-- Start screen -->
    <div x-show="!started" class="space-y-4">
        <h2 class="text-2xl font-semibold">Color Match</h2>

        <p>Instructions:</p>
        <ul class="text-left max-w-md mx-auto list-disc list-inside text-gray-700">
            <li>Match as many colors as you can within the time limit.</li>
            <li>Click on the color which looks the same as the one at the top.</li>
        </ul>

    
    <div class="flex justify-center">
        <button
            @click="window.dispatchEvent(new CustomEvent('play-video', { detail: '/storage/tutorials/color-match.mp4' }))"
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

    <!-- Game -->
    <div x-show="started" class="space-y-4">

        <p class="mb-2 font-semibold">
            Time left: <span x-text="timeLeft"></span>s
        </p>

        <!-- Target Color -->
        <div class="h-16 w-16 mx-auto rounded"
             :style="`background-color: ${targetColor || 'transparent'};`">
        </div>

        <p class="mb-2 font-semibold">
            Select a color that matches the target!
        </p>

        <!-- Color Options -->
        <div class="bg-white shadow-lg rounded-xl p-6">
            <div class="grid grid-cols-3 gap-6 justify-items-center">
                <template x-for="(color, index) in options" :key="index">
                    <button @click="selectColor(color)"
                            class="h-16 w-16 rounded-lg shadow-md hover:scale-105 transition-transform duration-150"
                            :style="`background-color: ${color};`">
                    </button>
                </template>
            </div>
        </div>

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
function colorMatchGame() {
    return {
        started: false,
        timeLeft: 60,
        timer: null,
        score: 0,
        targetColor: '',
        options: [],

        startGame() {
            if (this.timer) clearInterval(this.timer);

            this.started = true;
            this.timeLeft = 60;
            this.score = 0;

            this.generateNewRound();
            this.startTimer();
        },

        startTimer() {
            this.timer = setInterval(() => {
                if (this.timeLeft > 0) {
                    this.timeLeft--;
                } else {
                    this.endGame();
                }
            }, 1000);
        },

        generateNewRound() {
            this.targetColor = this.randomColor();
            const correctIndex = Math.floor(Math.random() * 6);
            this.options = [];

            for (let i = 0; i < 6; i++) {
                if (i === correctIndex) {
                    this.options.push(this.targetColor);
                } else {
                    let newColor;
                    do {
                        newColor = this.similarColor(this.targetColor);
                    } while (newColor === this.targetColor);
                    this.options.push(newColor);
                }
            }
        },

        selectColor(color) {
            if (!this.started) return;

            if (color === this.targetColor) this.score++;

            this.generateNewRound();
        },

        endGame() {
            if (this.timer) {
                clearInterval(this.timer);
                this.timer = null;
            }

            this.started = false;

            // Global score event (optional)
            window.dispatchEvent(new CustomEvent('set-global-score', { detail: { score: this.score } }));

            // Show result modal
            window.dispatchEvent(new CustomEvent('open-modal', { detail: 'game-result-modal' }));
            window.dispatchEvent(new CustomEvent('set-game-message', {
                detail: `Time's up! You got ${this.score} correct.`
            }));
        },

        randomColor() {
            const r = Math.floor(Math.random() * 256);
            const g = Math.floor(Math.random() * 256);
            const b = Math.floor(Math.random() * 256);
            return `rgb(${r}, ${g}, ${b})`;
        },

        similarColor(rgb) {
            const match = rgb.match(/\d+/g);
            let [r, g, b] = match.map(Number);

            const variation = 90;
            const change = () => Math.floor((Math.random() - 0.5) * variation);

            r = Math.max(0, Math.min(255, r + change()));
            g = Math.max(0, Math.min(255, g + change()));
            b = Math.max(0, Math.min(255, b + change()));

            return `rgb(${r}, ${g}, ${b})`;
        }
    }
}

document.addEventListener('alpine:init', () => {
    Alpine.data('colorMatchGame', colorMatchGame);
});
</script>