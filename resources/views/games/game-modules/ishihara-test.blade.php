<div x-data="ishiharaGame()" class="space-y-4 text-center max-w-md mx-auto">

    <!-- Start screen -->
    <div x-show="!started" class="space-y-4">
        <h2 class="text-2xl font-semibold">Ishihara Test</h2>
        @auth

        @else
            <p class="text-red-600">Your test results won't be saved until you create an account.</p>
        @endauth

        <p>Instructions:</p>
        <ul class="text-left max-w-md mx-auto list-disc list-inside text-gray-700">
            <li>Type the number you see in each plate.</li>
            <li>If you see nothing, leave it blank and submit.</li>
        </ul>

    <div class="flex justify-center">
        <button
            @click="window.dispatchEvent(new CustomEvent('play-video', { detail: '/storage/tutorials/ishihara.mp4' }))"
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


    <!-- Game screen -->
    <div x-show="started" class="space-y-4">

        <p class="text-sm text-gray-500">
            Plate <span x-text="currentIndex + 1"></span> /
            <span x-text="shuffledPlates.length"></span>
        </p>

        <img
            :src="currentPlate?.image"
            alt="Ishihara Plate"
            class="mx-auto w-48 h-48 object-contain">

        <form @submit.prevent="submitAnswer" class="space-y-2">

            <input
                x-ref="answerInput"
                type="text"
                inputmode="numeric"
                x-model="userAnswer"
                @input="userAnswer = userAnswer.replace(/[^0-9]/g, '')"
                placeholder="Enter number"
                class="border rounded p-2 w-full">

            <button
                type="submit"
                class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                Submit
            </button>

        </form>

    </div>

</div>

<script>
function ishiharaGame() {

    return {

        started:false,

        plates:@json($plates),

        shuffledPlates:[],
        currentIndex:0,
        currentPlate:null,

        userAnswer:'',

        results:[],
        correctPlates:[],
        incorrectPlates:[],

        startGame(){

            this.started = true

            this.results = []
            this.correctPlates = []
            this.incorrectPlates = []
            this.currentIndex = 0
            this.userAnswer = ''

            // shuffle plates
            this.shuffledPlates = [...this.plates]
                .map(p => ({ value:p, sort:Math.random() }))
                .sort((a,b)=>a.sort-b.sort)
                .map(({value})=>value)

            this.currentPlate = this.shuffledPlates[0]

            this.$nextTick(()=>{
                this.$refs.answerInput?.focus()
            })
        },


        submitAnswer() {
            if (!this.currentPlate) return

            const userVal = this.userAnswer.trim()
            const correct = Number(userVal) === Number(this.currentPlate.answer)

            const resultItem = {
                plateId: this.currentPlate.id,     
                correctPlate: this.currentPlate.answer,
                userAnswer: userVal || null,
                correct: correct
            }

            this.results.push(resultItem)

            if(correct) this.correctPlates.push(resultItem)
            else this.incorrectPlates.push(resultItem)

            this.userAnswer = ''
            this.currentIndex++

            if (this.currentIndex >= this.shuffledPlates.length) {
                this.endGame()
                return
            }

            this.currentPlate = this.shuffledPlates[this.currentIndex]

            this.$nextTick(()=>{
                this.$refs.answerInput?.focus()
            })
        },

        endGame() {

            this.started = false;

            // Calculate score
            const correct = this.correctPlates.length;
            const total = this.results.length;

            let vision = "";
            if (correct >= total * 0.9) vision = "Normal Color Vision";
            else if (correct >= total * 0.6) vision = "Possible Mild Color Vision Deficiency";
            else vision = "Possible Color Vision Deficiency";

            const score = correct;

            window.latestScore = score;

            window.dispatchEvent(
                new CustomEvent('set-test-result', {
                    detail: {
                        vision: vision,
                        correct: correct,
                        total: total,
                        results: this.results,
                        correctPlates: this.correctPlates,
                        incorrectPlates: this.incorrectPlates
                    }
                })
            );

            window.dispatchEvent(
                new CustomEvent('open-modal', {
                    detail: 'test-result-modal'
                })
            );

            fetch('/save-test', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    game_id: 'ishihara-test',
                    score: correct,
                    total: total,
                    results: this.results,
                    correctPlates: this.correctPlates,
                    incorrectPlates: this.incorrectPlates
                })
            })
        }
    }

}


document.addEventListener('alpine:init',()=>{
    Alpine.data('ishiharaGame',ishiharaGame)
})
</script>