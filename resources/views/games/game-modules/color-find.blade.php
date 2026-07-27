<div x-data="colorGridGame()" class="w-full p-6 space-y-8 text-center">

    <!-- Start Screen -->
    <div x-show="!started" class="space-y-4">

        <h2 class="text-2xl font-semibold">Find the Different Color</h2>

        <p>Instructions:</p>
        <ul class="text-left max-w-md mx-auto list-disc list-inside text-gray-700">
            <li>One square has a slightly different color.</li>
            <li>Find it before the timer runs out.</li>
            <li>Each correct guess increases the grid size.</li>
            <li>The color difference gets harder each round.</li>
        </ul>

    
    <div class="flex justify-center">
        <button
            @click="window.dispatchEvent(new CustomEvent('play-video', { detail: '/storage/tutorials/color-find.mp4' }))"
            class="bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-800 mt-4"
        >
            View Tutorial
        </button>
    </div>   

        <button
            @click="startGame"
            class="bg-green-600 text-white px-6 py-3 rounded hover:bg-green-800 mt-4">
            Start
        </button>

    </div>


    <!-- Game Screen -->
    <div x-show="started" class="space-y-6">

        <div class="flex justify-between max-w-md mx-auto text-sm font-semibold">
            <div>Score: <span x-text="score"></span></div>
            <div>Time: <span x-text="time"></span>s</div>
        </div>

        <!-- Grid -->
        <div class="flex justify-center">

            <div
                class="grid gap-2"
                style="width:400px"
                :style="`grid-template-columns: repeat(${gridSize}, 1fr);`">

                <template x-for="(cell,index) in cells" :key="index">
                    <div
                        @click="pick(index)"
                        class="rounded h-16 w-16 cursor-pointer transition hover:scale-105"
                        :style="`background:${cell}`">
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
function colorGridGame(){

    return{

        started:false,
        gridSize:2,   // ✅ start at 2x2
        maxGrid:4,    // ✅ cap at 4x4
        cells:[],
        oddIndex:0,
        score:0,
        time:30,
        timer:null,
        baseHue:0,
        diff:20,

        startGame(){

            this.started = true
            this.gridSize = 2   // ✅ reset to 2x2
            this.score = 0
            this.time = 30
            this.diff = 20

            this.generateGrid()

            this.timer = setInterval(()=>{
                this.time--

                if(this.time <= 0){
                    this.endGame()
                }

            },1000)
        },


        generateGrid(){

            let total = this.gridSize * this.gridSize

            this.baseHue = Math.floor(Math.random()*360)

            let base = `hsl(${this.baseHue},70%,50%)`
            let odd = `hsl(${this.baseHue + this.diff},70%,50%)`

            this.oddIndex = Math.floor(Math.random()*total)

            this.cells = []

            for(let i=0;i<total;i++){

                if(i === this.oddIndex){
                    this.cells.push(odd)
                }else{
                    this.cells.push(base)
                }

            }

        },


        pick(index){

            if(index === this.oddIndex){

                this.score++

                // ✅ 2 → 3 → 4 only
                if(this.score % 5 === 0 && this.gridSize < this.maxGrid){
                    this.gridSize++
                }

                // difficulty scaling
                if(this.score % 5 === 0 && this.diff > 4){
                    this.diff -= 2
                }

                this.generateGrid()

            }else{

                this.endGame()

            }

        },


        endGame(){

            clearInterval(this.timer)
            this.started = false

            window.dispatchEvent(new CustomEvent('set-global-score', { detail: { score: this.score } }));
            window.dispatchEvent(new CustomEvent('set-game-message',{ detail:`Game Over! Score: ${this.score}`}))
            window.dispatchEvent(new CustomEvent('open-modal',{ detail:'game-result-modal'}))

        }

    }

}

document.addEventListener('alpine:init',()=>{
    Alpine.data('colorGridGame',colorGridGame)
})
</script>