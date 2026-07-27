<div x-data="colorSortGame()" class="w-full p-6 space-y-8 text-center">

    <style>
        .color-grid {
            min-height: 300px;
        }
        /* prevent page scrolling while dragging */
        .touch-none {
            touch-action: none;
        }
    </style>

    <!-- Start screen -->
    <div x-show="!started" class="space-y-4">
        <h2 class="text-2xl font-semibold">Color Sort</h2>
        <p>Instructions:</p>
        <ul class="text-left max-w-md mx-auto list-disc list-inside text-gray-700">
            <li>Match as many colors as you can within the time limit.</li>
            <li>Drag a color onto one of the given options at the bottom.</li>
            <li>Choose the color that looks the closest to it.</li>
        </ul>

    <div class="flex justify-center">
        <button
            @click="window.dispatchEvent(new CustomEvent('play-video', { detail: '/storage/tutorials/color-sort.mp4' }))"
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
    <div x-show="started">

        <!-- Draggable Colors -->
        <div>
            <h2 class="mb-4 font-semibold">
                Drag these colors to the closest match
            </h2>

            <div class="grid grid-cols-3 gap-4 justify-items-center color-grid">
                <template x-for="(color, index) in randomColors" :key="index">
                    <div
                        @pointerdown="startPointer(index, $event)"
                        class="h-16 w-16 rounded-lg shadow-lg cursor-grab select-none touch-none"
                        :style="`background-color: ${color};`">
                    </div>
                </template>
            </div>
        </div>

        <!-- Drop Targets -->
        <div class="flex flex-wrap justify-center gap-6 mt-6">
            <template x-for="(ref, index) in referenceColors" :key="index">
                <div
                    class="bg-white rounded-xl shadow-lg p-4 flex flex-col items-center"
                    :data-drop-index="index">

                    <div class="h-20 w-20 rounded-xl shadow"
                        :style="`background-color: ${ref};`">
                    </div>
                </div>
            </template>
        </div>

        <!-- Score -->
        <div class="font-semibold text-lg mt-4">
            Score: <span x-text="score"></span> /
            <span x-text="totalSorted"></span>
            <span class="ml-4">
                Time Left: <span x-text="timeLeft"></span>s
            </span>
        </div>
    </div>
</div>

<!-- RESULT MODAL -->
<x-modal name="game-result-modal" :show="false">
    <div class="p-6 text-center" x-data="{ message: '' }"
         x-init="window.addEventListener('set-game-message', e => message = e.detail)">
        
        <p class="font-semibold text-gray-800 text-lg" x-text="message"></p>

        <div class="mt-4 flex justify-center">
            <button
                @click="$dispatch('close-modal', 'game-result-modal')"
                class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                Close
            </button>
        </div>
    </div>
</x-modal>

<script>
function colorSortGame() {
    return {
        started: false,
        referenceColors: [],
        randomColors: [],

        pointerIndex: null,

        score: 0,
        totalSorted: 0,
        roundIndex: 0,
        maxRounds: [3, 6, 9, 12, 15, 18],

        timeLeft: 90,
        timer: null,

        startGame() {
            if (this.timer) clearInterval(this.timer);

            this.started = true;
            this.score = 0;
            this.totalSorted = 0;
            this.roundIndex = 0;
            this.timeLeft = 90;

            this.startRound();
            this.startTimer();
        },

        /* =========================
           POINTER DRAG (ALL DEVICES)
        ========================= */

        startPointer(index, event) {
            this.pointerIndex = index;

            // Lock pointer to element (required for Android/iOS)
            event.target.setPointerCapture(event.pointerId);

            const move = (e) => {
                e.preventDefault(); // stop page scrolling
            };

            const up = (e) => {
                if (this.pointerIndex === null) return;

                const element = document.elementFromPoint(
                    e.clientX,
                    e.clientY
                );

                const dropZone = element?.closest('[data-drop-index]');

                if (dropZone) {
                    const dropIndex = parseInt(dropZone.dataset.dropIndex);
                    this.handleDrop(dropIndex);
                }

                this.pointerIndex = null;

                try {
                    event.target.releasePointerCapture(event.pointerId);
                } catch {}

                window.removeEventListener('pointermove', move, { passive: false });
                window.removeEventListener('pointerup', up);
            };

            window.addEventListener('pointermove', move, { passive: false });
            window.addEventListener('pointerup', up);
        },

        handleDrop(bucketIndex) {
            const index = this.pointerIndex;

            if (index === null) return;

            const chosenColor = this.randomColors[index];
            const correctBucket = this.getClosestHueIndex(chosenColor);

            if (correctBucket === bucketIndex) this.score++;
            else this.score = Math.max(0, this.score - 1);

            this.randomColors.splice(index, 1);
            this.pointerIndex = null;

            this.totalSorted++;

            if (this.randomColors.length === 0) {
                this.roundIndex++;
                if (this.roundIndex < this.maxRounds.length) this.startRound();
                else this.endGame();
            }
        },

        /* =========================
           GAME FLOW
        ========================= */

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

        stopTimer() {
            if (this.timer) {
                clearInterval(this.timer);
                this.timer = null;
            }
        },

        startRound() {
            const count = this.maxRounds[this.roundIndex];
            this.generateReferenceColors();
            this.generateRandomColors(count);
        },

        generateReferenceColors() {
            this.referenceColors = [];
            for (let i = 0; i < 4; i++) {
                this.referenceColors.push(this.randomColor());
            }
        },

        generateRandomColors(count) {
            this.randomColors = [];

            for (let i = 0; i < count; i++) {
                const ref =
                    this.referenceColors[Math.floor(Math.random() * 4)];
                this.randomColors.push(this.similarColor(ref));
            }
        },

        endGame() {
            this.stopTimer();
            this.started = false;

            window.dispatchEvent(
                new CustomEvent('set-global-score', {
                    detail: { score: this.score },
                })
            );

            window.dispatchEvent(
                new CustomEvent('open-modal', {
                    detail: 'game-result-modal',
                })
            );

            window.dispatchEvent(
                new CustomEvent('set-game-message', {
                    detail: `Game over! Your score: ${this.score} / ${this.totalSorted}`,
                })
            );
        },

        /* =========================
           COLOR LOGIC
        ========================= */

        getClosestHueIndex(color) {
            const targetHue = this.rgbToHue(color);

            let closestIndex = 0;
            let smallestDistance = 360;

            this.referenceColors.forEach((ref, index) => {
                const distance = this.hueDistance(
                    targetHue,
                    this.rgbToHue(ref)
                );

                if (distance < smallestDistance) {
                    smallestDistance = distance;
                    closestIndex = index;
                }
            });

            return closestIndex;
        },

        hueDistance(h1, h2) {
            const diff = Math.abs(h1 - h2);
            return Math.min(diff, 360 - diff);
        },

        rgbToHue(rgb) {
            const [r, g, b] = rgb.match(/\d+/g).map(x => x / 255);

            const max = Math.max(r, g, b);
            const min = Math.min(r, g, b);
            const delta = max - min;

            let hue = 0;

            if (delta === 0) hue = 0;
            else if (max === r) hue = 60 * ((g - b) / delta % 6);
            else if (max === g) hue = 60 * ((b - r) / delta + 2);
            else hue = 60 * ((r - g) / delta + 4);

            if (hue < 0) hue += 360;

            return hue;
        },

        randomColor() {
            const r = Math.floor(Math.random() * 256);
            const g = Math.floor(Math.random() * 256);
            const b = Math.floor(Math.random() * 256);

            return `rgb(${r}, ${g}, ${b})`;
        },

        similarColor(rgb) {
            const [r, g, b] = rgb.match(/\d+/g).map(Number);

            const variation = 40;

            const rand = v =>
                Math.max(
                    0,
                    Math.min(
                        255,
                        v + Math.floor((Math.random() - 0.5) * variation)
                    )
                );

            return `rgb(${rand(r)},${rand(g)},${rand(b)})`;
        },
    };
}

document.addEventListener('alpine:init', () => {
    Alpine.data('colorSortGame', colorSortGame);
});
</script>