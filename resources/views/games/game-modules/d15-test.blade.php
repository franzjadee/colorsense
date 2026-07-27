<div x-data="d15Test()" class="space-y-4 text-center w-full px-4 sm:px-6 lg:px-0 max-w-6xl mx-auto" >

    <!-- Start Screen -->
    <div x-show="!started" class="space-y-4">
        <h2 class="text-xl sm:text-2xl font-semibold">Farnsworth D15 Test</h2>

        @auth
        @else
            <p class="text-red-600 text-sm sm:text-base">Your test results won't be saved until you create an account.</p>
        @endauth

        <p class="text-sm sm:text-base">Instructions:</p>

        <ul class="text-left max-w-md mx-auto list-disc list-inside text-gray-700 text-sm sm:text-base space-y-1">
            <li>You will see 15 colored tiles.</li>
            <li>Arrange them so the colors transition smoothly.</li>
            <li>The leftmost tile is the reference color.</li>
            <li>Click two tiles to swap their positions.</li>
            <li>Press submit when finished.</li>
        </ul>

    <div class="flex justify-center">
        <button
            @click="window.dispatchEvent(new CustomEvent('play-video', { detail: '/storage/tutorials/d15.mp4' }))"
            class="bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-800 mt-4"
        >
            View Tutorial
        </button>
    </div>    

        <button
            @click="startTest"
            class="bg-green-600 text-white px-4 sm:px-6 py-2 sm:py-3 rounded hover:bg-green-800 mt-4 text-sm sm:text-base">
            Start
        </button>
    </div>

    <!-- Test Screen -->
    <div x-show="started" class="space-y-6">

        <div class="font-semibold text-lg sm:text-xl">
            Arrange the colors
        </div>

        <div class="flex flex-wrap gap-2 justify-center overflow-x-auto py-6">

            <!-- Anchor -->
            <div
                class="h-12 w-12 sm:h-16 sm:w-16 rounded-lg shadow-md border-4 border-black flex-shrink-0"
                :style="`background-color: ${anchorColor}`">
            </div>

            <!-- Test Tiles -->
            <template x-for="(tile, index) in tiles" :key="index">
                <div
                    @click="selectTile(index)"
                    class="h-12 w-12 sm:h-16 sm:w-16 rounded-lg shadow-md cursor-pointer transition-transform flex-shrink-0"
                    :class="{'ring-4 ring-blue-500': selected === index}"
                    :style="`background-color: ${tile}`">
                </div>
            </template>

        </div>

        <button
            @click="submitTest"
            class="bg-blue-600 text-white px-4 sm:px-6 py-2 sm:py-3 rounded hover:bg-blue-800 text-sm sm:text-base">
            Submit
        </button>

    </div>

</div>

<script>
function d15Test() {

return {

    started:false,
    tiles:[],
    selected:null,

    anchorHue:0,
    anchorColor:"",
    correctOrder:[],

    startTest(){

        this.started = true

        const d15Hues = [
            0,20,45,75,110,
            135,160,185,210,
            230,250,270,290,
            310,330
        ]

        const rotate = Math.floor(Math.random()*360)

        const hues = d15Hues.map(h => (h + rotate) % 360)

        this.anchorHue = hues[0]
        this.anchorColor = `hsl(${this.anchorHue},70%,50%)`

        const testHues = hues.slice(1)

        this.correctOrder = [...testHues]

        this.tiles = testHues
            .map(h => `hsl(${h},70%,50%)`)
            .sort(()=>Math.random()-0.5)

    },

    selectTile(index){

        if(this.selected === null){
            this.selected = index
            return
        }

        if(this.selected === index){
            this.selected = null
            return
        }

        let temp = this.tiles[this.selected]
        this.tiles[this.selected] = this.tiles[index]
        this.tiles[index] = temp

        this.selected = null
    },

    submitTest(){

        const order = this.tiles.map(color=>{
            const hue = color.match(/hsl\((\d+)/)[1]
            return parseInt(hue)
        })

        let vectors = []

        for(let i=0;i<order.length-1;i++){

            let diff = order[i+1] - order[i]

            if(diff > 180) diff -= 360
            if(diff < -180) diff += 360

            vectors.push(diff)
        }

        function axisError(vectors,axis){

            let error = 0

            for(let v of vectors){

                let diff = Math.abs(v - axis)
                diff = Math.min(diff,360-diff)

                error += diff
            }

            return error
        }

        let protan = axisError(vectors,15)
        let deutan = axisError(vectors,75)
        let tritan = axisError(vectors,135)

        let axisScores = {
            protan,
            deutan,
            tritan
        }

        let minAxisValue = Math.min(protan,deutan,tritan)

        let axisName = "none"

        if(minAxisValue === protan) axisName = "Protan"
        if(minAxisValue === deutan) axisName = "Deutan"
        if(minAxisValue === tritan) axisName = "Tritan"

        // Total error
        let totalError = vectors.reduce((a,b)=>a+Math.abs(b),0)

        let vision = "Normal Color Vision"

        if(totalError > 300){
            vision = `Strong ${axisName} Color Defect`
        }
        else if(totalError > 120){
            vision = `Possible ${axisName} Color Defect`
        }

        const result = {
            vision: vision,
            error: totalError,
            axis: axisName,
            order: order,          
            anchor: this.anchorHue, 
            axisScores: axisScores  
        }

        window.latestScore = totalError

        window.dispatchEvent(
            new CustomEvent('set-test-result',{
                detail: result
            })
        )

        window.dispatchEvent(new CustomEvent('open-modal', {
            detail: 'test-result-modal'
        }))

       setTimeout(()=>{
            const canvas = document.getElementById("d15Canvas")
            if(canvas){
                this.drawResult(order)
            }
        },100)

    },

drawResult(order){

    const canvas = document.getElementById("d15Canvas")
    if(!canvas) return

    const ctx = canvas.getContext("2d")

    const centerX = 210
    const centerY = 210
    const radius = 160

    ctx.clearRect(0,0,canvas.width,canvas.height)

    function drawAxis(angle,color){

        const rad = (angle-90) * Math.PI/180

        const x1 = centerX + Math.cos(rad)*radius
        const y1 = centerY + Math.sin(rad)*radius

        const x2 = centerX - Math.cos(rad)*radius
        const y2 = centerY - Math.sin(rad)*radius

        ctx.beginPath()
        ctx.moveTo(x1,y1)
        ctx.lineTo(x2,y2)

        ctx.strokeStyle = color
        ctx.lineWidth = 1
        ctx.stroke()
    }

    // Draw confusion axes
    drawAxis(15,"red")
    drawAxis(75,"green")
    drawAxis(135,"blue")

    let points = []

    for(let i=0;i<this.correctOrder.length;i++){

        const angle = (i / this.correctOrder.length) * Math.PI * 2 - Math.PI/2

        const x = centerX + Math.cos(angle) * radius
        const y = centerY + Math.sin(angle) * radius

        points.push({x,y})
    }

    // Draw user line
    ctx.beginPath()

    const firstIndex = this.correctOrder.indexOf(order[0])
    ctx.moveTo(points[firstIndex].x,points[firstIndex].y)

    for(let i=1;i<order.length;i++){

        const idx = this.correctOrder.indexOf(order[i])

        ctx.lineTo(points[idx].x,points[idx].y)
    }

    ctx.strokeStyle = "black"
    ctx.lineWidth = 2
    ctx.stroke()

    // Draw caps
    for(let i=0;i<this.correctOrder.length;i++){

        const hue = this.correctOrder[i]

        const x = points[i].x
        const y = points[i].y

        ctx.beginPath()
        ctx.arc(x,y,12,0,Math.PI*2)

        ctx.fillStyle = `hsl(${hue},70%,50%)`
        ctx.fill()

        ctx.strokeStyle = "#000"
        ctx.stroke()
    }

}

}
}

document.addEventListener('alpine:init',()=>{
    Alpine.data('d15Test',d15Test)
})
</script>