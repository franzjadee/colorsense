<div x-data="colorMixingGame()" class="space-y-8 max-w-3xl mx-auto">

    <style>
        .color-btn {
            transition: transform 0.15s ease, opacity 0.15s ease;
        }
        .color-btn.active {
            transform: scale(1.1);
        }
    </style>

    <!-- Start Screen -->
    <div x-show="!started" class="space-y-4">
        <h2 class="text-2xl font-semibold">Color Mixing Lab</h2>

        <p>Instructions:</p>
        <ul class="text-left max-w-md mx-auto list-disc list-inside text-gray-700">
            <li>Memorize the target color.</li>
            <li>Select the two colors that can mix to create it.</li>
            <li>Rounds 1–10 have 3 options; after that, 4 options appear.</li>
            <li>Points increase with combos and later stages.</li>
            <li>You have 1 minute and 30 seconds to score as many points as possible!</li>
        </ul>

    
    <div class="flex justify-center">
        <button
            @click="window.dispatchEvent(new CustomEvent('play-video', { detail: '/storage/tutorials/color-mixing-lab.mp4' }))"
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

    <!-- Game Content -->
    <div x-show="started" class="space-y-8">

        <div>
            <h2 class="text-xl font-semibold mb-4">
                Which colors can make this?
            </h2>

            <div class="h-40 w-40 mx-auto rounded-xl shadow-lg border border-gray-300"
                 :style="`background-color: ${targetColor}`">
            </div>
        </div>

        <div>
            Round: <span x-text="round"></span>
        </div>

        <!-- Color Options -->
        <div x-show="!showAnswer" class="flex justify-center gap-6 flex-wrap">
            <template x-for="color in options" :key="color">
                <button
                    @click="selectColor(color)"
                    class="color-btn h-24 w-24 rounded-xl shadow-lg border border-gray-200"
                    :class="{ 'active ring-4 ring-black': selected.includes(color) }"
                    :style="`background-color: ${color}`">
                </button>
            </template>
        </div>

        <!-- Correct Answer Display -->
        <div x-show="showAnswer" class="text-center space-y-4">

            <div class="text-lg font-semibold"
                 :class="answerWasCorrect ? 'text-green-600' : 'text-red-600'">

                <span x-text="answerWasCorrect ? 'Correct!' : 'Not quite!'"></span>

            </div>

            <div>
                Correct combination:
            </div>

            <div class="flex justify-center gap-4">
                <template x-for="color in correctPair" :key="color">
                    <div class="h-16 w-16 rounded-lg border shadow"
                         :style="`background-color: ${color}`">
                    </div>
                </template>
            </div>

            <button
                @click="continueRound"
                class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">
                Next Round
            </button>

        </div>

        <div class="font-semibold text-lg">
            <span class="ml-6">Score: <span x-text="score"></span></span>
            <span class="ml-6">Time Left: <span x-text="timeLeft"></span>s</span>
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
function colorMixingGame() {
    return {
        started: false,
        baseColors: [
            'rgb(255,0,0)', 'rgb(0,0,255)', 'rgb(0,255,0)',
            'rgb(255,255,0)', 'rgb(255,0,255)', 'rgb(0,255,255)'
        ],

        options: [],
        selected: [],
        targetColor: '',
        correctPair: [],

        showAnswer: false,
        answerWasCorrect: false,

        score: 0,
        round: 1,
        combo: 0,
        timeLeft: 90,
        timer: null,

        init() {},

        startGame() {
            this.started = true;
            this.score = 0;
            this.round = 1;
            this.combo = 0;
            this.selected = [];
            this.options = [];
            this.targetColor = '';
            this.correctPair = [];
            this.showAnswer = false;
            this.answerWasCorrect = false;

            this.startTimer();
            this.nextRound();
        },

        stopTimer() {
            if (this.timer) clearInterval(this.timer);
            this.timer = null;
        },

        startTimer() {
            if (this.timer) clearInterval(this.timer);

            this.timer = setInterval(() => {
                this.timeLeft--;
                if (this.timeLeft <= 0) {
                    this.stopTimer();
                    this.endGame();
                }
            }, 1000);
        },

        nextRound() {
            this.selected = [];
            this.showAnswer = false;
            this.answerWasCorrect = false;

            const numOptions = this.round <= 10 ? 3 : 4;
            this.options = this.shuffle([...this.baseColors]).slice(0, numOptions);
            this.correctPair = this.shuffle([...this.options]).slice(0, 2);
            this.targetColor = this.mixColors(this.correctPair[0], this.correctPair[1]);
        },

        selectColor(color) {
            if (this.selected.includes(color)) {
                this.selected = this.selected.filter(c => c !== color);
                return;
            }

            if (this.selected.length < 2) this.selected.push(color);

            if (this.selected.length === 2) this.checkAnswer();
        },

        checkAnswer() {
            const mixed = this.mixColors(this.selected[0], this.selected[1]);
            const basePoints = this.round <= 10 ? 1 : 2;

            this.answerWasCorrect = mixed === this.targetColor;

            if (this.answerWasCorrect) {
                this.combo = Math.min(this.combo + 1, 2);
                this.score += basePoints + this.combo;
            } else {
                this.combo = 0;
            }

            // Pause timer while showing answer
            this.stopTimer();
            this.showAnswer = true;
        },

        continueRound() {
            this.round++;
            this.nextRound();
            this.startTimer(); // resume timer
        },

        endGame() {
            this.stopTimer();
            this.started = false;

            window.dispatchEvent(new CustomEvent('set-global-score', { detail: { score: this.score } }));
            window.dispatchEvent(new CustomEvent('open-modal', { detail: 'game-result-modal' }));
            window.dispatchEvent(new CustomEvent('set-game-message', {
                detail: `Time's up! Final score: ${this.score}`
            }));
        },

        mixColors(c1, c2) {
            const rgb1 = c1.match(/\d+/g).map(Number);
            const rgb2 = c2.match(/\d+/g).map(Number);

            const mixed = rgb1.map((val, i) => Math.floor((val + rgb2[i]) / 2));

            return `rgb(${mixed[0]},${mixed[1]},${mixed[2]})`;
        },

        shuffle(array) {
            for (let i = array.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [array[i], array[j]] = [array[j], array[i]];
            }
            return array;
        }
    }
}

document.addEventListener('alpine:init', () => {
    Alpine.data('colorMixingGame', colorMixingGame);
});
</script>