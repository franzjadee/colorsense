<div x-data="colorFlipGame()" class="space-y-4 text-center max-w-md mx-auto">

    <!-- Start Screen -->
    <div x-show="!started" class="space-y-4">
        <h2 class="text-2xl font-semibold">Color Flip</h2>
        <p>Instructions:</p>
        <ul class="text-left max-w-md mx-auto list-disc list-inside text-gray-700">
            <li>Flip the tiles to reveal colors.</li>
            <li>Match pairs of the same color to clear them.</li>
            <li>Clear the board before the timer runs out to advance to a bigger board!</li>
            <li>Points are awarded per match — lasting longer earns more points!</li>
        </ul>

    
    <div class="flex justify-center">
        <button
            @click="window.dispatchEvent(new CustomEvent('play-video', { detail: '/storage/tutorials/color-flip.mp4' }))"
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

    <!-- Game Screen -->
    <div x-show="started" class="space-y-6">

        <!-- Timer & Score -->
        <div class="flex justify-between font-semibold text-lg px-4">
            <span>Score: <span x-text="score"></span></span>
            <span>Time left: <span x-text="timeLeft"></span>s</span>
        </div>

        <!-- Tile Grid -->
        <div class="flex justify-center">
            <div class="grid gap-2 max-w-xs mx-auto"
            :style="`grid-template-columns: repeat(${Math.sqrt(tiles.length)}, 1fr);`">
                <template x-for="(tile, index) in tiles" :key="index">
                    <div @click="flipTile(index)"
                        class="h-16 w-16 rounded-lg shadow-md cursor-pointer flex items-center justify-center
                                transition-transform duration-150"
                        :class="{ 
                            'bg-gray-300': !flipped.includes(index) && !matched.includes(index),
                            'ring-2 ring-green-500': matched.includes(index),
                            'scale-105': flipped.includes(index) && !matched.includes(index) 
                        }"
                        :style="flipped.includes(index) || matched.includes(index) ? `background-color: ${tile};` : ''">
                    </div>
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
function colorFlipGame() {
    return {
        started: false,
        tiles: [],
        flipped: [],      
        matched: [],      
        score: 0,
        timeLeft: 60,
        timer: null,
        boardSize: 2,
        busy: false,       

        startGame() {
            this.started = true;
            this.score = 0;
            this.boardSize = 2;
            this.resetBoard();
            this.startTimer();
        },

        resetBoard() {
            const totalTiles = this.boardSize * this.boardSize;
            const colors = [];

            for (let i = 0; i < totalTiles / 2; i++) {
                const color = this.randomColor();
                colors.push(color, color);
            }

            this.tiles = colors.sort(() => Math.random() - 0.5);
            this.flipped = [];
            this.matched = [];
            this.busy = false;
        },

        startTimer() {
            if (this.timer) clearInterval(this.timer);
            this.timeLeft = 60;

            this.timer = setInterval(() => {
                this.timeLeft--;
                if (this.timeLeft <= 0) {
                    clearInterval(this.timer);
                    this.endGame();
                }
            }, 1000);
        },

        flipTile(index) {
            if (this.flipped.includes(index) || this.matched.includes(index) || this.busy) return;

            this.flipped.push(index);

            if (this.flipped.length === 2) {
                this.busy = true;  
                const [first, second] = this.flipped;

                if (this.tiles[first] === this.tiles[second]) {
                    this.matched.push(first, second);
                    this.score += 10;
                    this.flipped = [];
                    this.busy = false;

                    if (this.matched.length === this.tiles.length) {
                        if (this.boardSize < 4) {
                                this.boardSize += 2;
                            }
                        this.resetBoard();
                        this.timeLeft = 60;
                    }
                } else {
                    setTimeout(() => {
                        this.flipped = [];
                        this.busy = false;
                    }, 800);
                }
            }
        },

        endGame() {
            if (this.timer) {
                clearInterval(this.timer);
                this.timer = null;
            }

            this.started = false;

            // Send score to the global wrapper
            window.dispatchEvent(new CustomEvent('set-global-score', { detail: { score: this.score } }));

            // Open the unified modal
            window.dispatchEvent(new CustomEvent('open-modal', { detail: 'game-result-modal' }));

            // Set the modal message
            window.dispatchEvent(new CustomEvent('set-game-message', { detail: `Game over! Your score: ${this.score}` }));
        },

        randomColor() {
            const r = Math.floor(Math.random() * 256);
            const g = Math.floor(Math.random() * 256);
            const b = Math.floor(Math.random() * 256);
            return `rgb(${r}, ${g}, ${b})`;
        }
    }
}

document.addEventListener('alpine:init', () => {
    Alpine.data('colorFlipGame', colorFlipGame);
});
</script>