<div x-data="colorSequenceGame()" class="w-full p-6 space-y-8 text-center">

    <style>
        .color-btn {
            transition: transform 0.15s ease, opacity 0.15s ease;
        }
        .color-btn.active {
            transform: scale(1.1);
            opacity: 1 !important;
        }
        .color-btn.disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }
    </style>
  
    <!-- Start screen -->
    <div x-show="!started" class="space-y-4">
        <h2 class="text-2xl font-semibold">Color Sequence</h2>
        <p>Instructions:</p>
        <ul class="text-left max-w-md mx-auto list-disc list-inside text-gray-700">
            <li>Pay attention as the box blinks colors.</li>
            <li>Copy the order in which the colors appear.</li>
            <li>The sequence will get longer as the game goes on.</li>
        </ul>

        
    <div class="flex justify-center">
        <button
            @click="window.dispatchEvent(new CustomEvent('play-video', { detail: '/storage/tutorials/color-sequence.mp4' }))"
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
    <div x-show="started">

        <!-- Display Box -->
        <div>
            <h2 class="text-xl font-semibold mb-4" x-text="countdown > 0 ? 'Get Ready: ' + countdown : 'Memorize the sequence'"></h2>
            <div class="h-40 w-40 mx-auto rounded-xl shadow-lg border border-gray-300"
                :style="`background-color: ${currentDisplayColor}`">
            </div>
        </div>

        <div class="font-semibold text-lg">
            Level: <span x-text="level"></span>
        </div>

        <!-- Color Buttons -->
        <div class="flex justify-center gap-6 flex-wrap">
            <template x-for="color in colors" :key="color">
                <button
                    @click="handleUserInput(color)"
                    :disabled="!canPressButtons"
                    :class="{'disabled': !canPressButtons, 'active': activeButton === color}"
                    class="color-btn h-24 w-24 rounded-xl shadow-lg border border-gray-200 opacity-80"
                    :style="`background-color: ${color}`">
                </button>
            </template>
        </div>

        <!-- Info -->
        <div class="font-semibold text-lg">
            <span class="ml-4">
                Time Left: <span x-text="timeLeft"></span>s
            </span>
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
function colorSequenceGame() {
    return {
        started: false,
        colors: ['#ef4444', '#3b82f6', '#22c55e', '#eab308'],

        sequence: [],
        userSequence: [],
        level: 1,

        baseSpeed: 1500,
        maxSpeedMultiplier: 1.5,

        currentDisplayColor: '#e5e7eb',
        activeButton: null,
        isPlayingSequence: false,
        canPressButtons: false,

        countdown: 0,
        timeLeft: 30,
        timer: null,
        score: 0,

        init() {},

        async startGame() {
            this.started = true;
            this.sequence = [];
            this.userSequence = [];
            this.level = 1;
            this.score = 0;
            this.countdown = 3;

            this.stopTimer();
            this.canPressButtons = false;

            // 3-second countdown before sequence
            while (this.countdown > 0) {
                await this.sleep(1000);
                this.countdown--;
            }

            this.nextRound();
        },

        nextRound() {
            this.userSequence = [];
            this.sequence.push(this.randomColor());
            this.playSequence();
        },

        getSpeed() {
            let multiplier = Math.min(1 + (this.level * 0.1), this.maxSpeedMultiplier);
            return this.baseSpeed / multiplier;
        },

        async playSequence() {
            this.isPlayingSequence = true;
            this.canPressButtons = false;
            this.stopTimer();

            for (let color of this.sequence) {
                this.currentDisplayColor = color;
                this.activeButton = color;
                await this.sleep(this.getSpeed() / 2);
                this.currentDisplayColor = '#e5e7eb';
                this.activeButton = null;
                await this.sleep(this.getSpeed() / 2);
            }

            this.isPlayingSequence = false;
            this.canPressButtons = true; // user can now press buttons
            this.startTimer(); // start timer after sequence
        },

        handleUserInput(color) {
            if (!this.canPressButtons) return;

            this.userSequence.push(color);
            this.flashButton(color);
            this.checkInput();
        },

        checkInput() {
            const index = this.userSequence.length - 1;

            if (this.userSequence[index] !== this.sequence[index]) {
                this.endGame();
                return;
            }

            if (this.userSequence.length === this.sequence.length) {
                this.stopTimer();
                this.level++;
                this.score += 10;
                setTimeout(() => this.nextRound(), 800);
            }
        },

        startTimer() {
            this.timeLeft = 30;

            this.timer = setInterval(() => {
                this.timeLeft--;
                if (this.timeLeft <= 0) {
                    this.stopTimer();
                    this.endGame();
                }
            }, 1000);
        },

        stopTimer() {
            if (this.timer) {
                clearInterval(this.timer);
                this.timer = null;
            }
        },

        endGame() {
            this.stopTimer();
            this.started = false;

            window.dispatchEvent(new CustomEvent('set-global-score', { detail: { score: this.score } }));

            window.dispatchEvent(new CustomEvent('open-modal', { detail: 'game-result-modal' }));
            window.dispatchEvent(new CustomEvent('set-game-message', {
                detail: `Game over! You reached level ${this.level}. Final score: ${this.score}`
            }));
        },

        flashButton(color) {
            this.activeButton = color;
            setTimeout(() => this.activeButton = null, 200);
        },

        randomColor() {
            return this.colors[Math.floor(Math.random() * this.colors.length)];
        },

        sleep(ms) {
            return new Promise(resolve => setTimeout(resolve, ms));
        }
    }
}

document.addEventListener('alpine:init', () => {
    Alpine.data('colorSequenceGame', colorSequenceGame);
});
</script>