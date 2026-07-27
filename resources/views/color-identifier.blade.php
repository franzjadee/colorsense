<x-app-layout>

    <div class="py-10 bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500">
        <div class="max-w-4xl mx-auto px-4">
            <div class="bg-white rounded-2xl shadow-lg p-8 space-y-8">

                <div class="mt-6 flex flex-row items-center justify-center text-center space-x-3">
                    <div id="colorPreview" class="w-16 h-16 border rounded"></div>
                    <p id="colorName" class="ms-3 font-bold" style="font-size: 30px"></p>
                </div>

                <!-- ---------- Canvas & Color Picker ---------- -->
                <div class="flex justify-center relative">
                    <div class="rounded-xl overflow-hidden border shadow-sm">
                        <canvas id="canvas"
                            class="w-full max-w-full md:max-w-[800px] bg-gray-50 opacity-50 cursor-not-allowed"
                        ></canvas>
                    </div>

                    <div id="zoomLens"
                        class="absolute hidden w-24 h-24 rounded-full border-4 border-white shadow-xl pointer-events-none overflow-hidden bg-white">
                    </div>

                    <div id="colorBubble"
                        class="absolute hidden px-3 py-1 rounded-full text-white text-xs font-semibold shadow-lg pointer-events-none transition-all duration-150">
                    </div>
                </div>

     

                                <!-- ---------- Mobile Buttons ---------- -->
                <div class="flex justify-center space-x-4 md:hidden">
                    <button id="uploadFileBtn"
                            class="px-4 py-2 bg-blue-500 text-white rounded-full shadow hover:bg-blue-600 transition">
                        Upload Image
                    </button>
                    <button id="openCameraBtn"
                            class="px-4 py-2 bg-blue-500 text-white rounded-full shadow hover:bg-blue-600 transition">
                        Take Picture
                    </button>

                    <!-- Hidden inputs -->
                    <input type="file" id="fileInput" accept="image/*" class="hidden">
                    <input type="file" id="cameraInput" accept="image/*" capture="environment" class="hidden">
                </div>

                <!-- ---------- Desktop Drag / Upload ---------- -->
                <div class="text-center hidden md:block">
                    <label class="cursor-pointer inline-flex items-center px-6 py-3 bg-blue-500 text-white text-sm font-medium rounded-full shadow hover:bg-blue-600 transition">
                        Upload Image
                        <input type="file" id="imageUpload" accept="image/*" class="hidden">
                    </label>
                </div>

            </div>
        </div>
    </div>

    <!-- ---------- Scripts ---------- -->
    <script>
  let imageLoaded = false;
let canvasImage = ""

const canvas = document.getElementById('canvas');
const ctx = canvas.getContext('2d');
const colorPreview = document.getElementById('colorPreview');
const zoomLens = document.getElementById("zoomLens");

let img = new Image();


// ---------- IMAGE LOADING ----------
function loadImage(file) {
    const reader = new FileReader();
        reader.onload = e => {
            img.onload = () => {
                imageLoaded = true;

                const isDesktop = window.innerWidth > 768;
                const canvasWidth = isDesktop ? 800 : canvas.clientWidth;
                const canvasHeight = isDesktop ? 400 : canvasWidth * 1.1;

                canvas.width = canvasWidth;
                canvas.height = canvasHeight;

                const scale = Math.min(canvasWidth / img.width, canvasHeight / img.height);
                const imgWidth = img.width * scale;
                const imgHeight = img.height * scale;
                const offsetX = (canvasWidth - imgWidth) / 2;
                const offsetY = (canvasHeight - imgHeight) / 2;

                ctx.clearRect(0, 0, canvas.width, canvas.height);
                ctx.drawImage(img, offsetX, offsetY, imgWidth, imgHeight);

                canvasImage = canvas.toDataURL();
                zoomLens.style.backgroundImage = `url(${canvasImage})`;

                canvas.classList.remove("opacity-50", "cursor-not-allowed");
                canvas.classList.add("cursor-crosshair");
            };
            img.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }


    // ---------- FILE INPUTS ----------
    document.getElementById('uploadFileBtn')?.addEventListener('click', () => {
        document.getElementById('fileInput').click();
    });
    document.getElementById('openCameraBtn')?.addEventListener('click', () => {
        document.getElementById('cameraInput').click();
    });

    document.getElementById('fileInput')?.addEventListener('change', e => {
        const file = e.target.files[0]; if(file) loadImage(file);
    });

    document.getElementById('cameraInput')?.addEventListener('change', e => {
        const file = e.target.files[0]; if(file) loadImage(file);
    });

    const upload = document.getElementById('imageUpload');
    upload?.addEventListener('change', e => {
        const file = e.target.files[0]; if(file) loadImage(file);
    });


    // ---------- DRAG & DROP ----------
    const dropArea = canvas.parentElement;

    dropArea.addEventListener("dragover", e => {
        e.preventDefault();
        dropArea.classList.add("ring-4", "ring-blue-400");
    });

    dropArea.addEventListener("dragleave", e => {
        dropArea.classList.remove("ring-4", "ring-blue-400");
    });

    dropArea.addEventListener("drop", e => {
        e.preventDefault();
        dropArea.classList.remove("ring-4", "ring-blue-400");

        const file = e.dataTransfer.files[0];
        if(file && file.type.startsWith("image/")) loadImage(file);
    });


    // ---------- PASTE IMAGE ----------
    document.addEventListener("paste", e => {
        const items = e.clipboardData.items;

        for(let i=0;i<items.length;i++){
            if(items[i].type.startsWith("image/")){
                const file = items[i].getAsFile();
                if(file) loadImage(file);
                break;
            }
        }
    });


    // ---------- NEUTRAL COLOR DETECTION ----------
    function normalizeColor(r,g,b){

        const brightness = (r+g+b)/3;

        const diffRG = Math.abs(r-g);
        const diffRB = Math.abs(r-b);
        const diffGB = Math.abs(g-b);

        if(diffRG < 10 && diffRB < 10 && diffGB < 10){

            if(brightness < 40) return "Black";
            if(brightness > 220) return "White";

            return "Gray";
        }

        return null;
    }


    // ---------- COLOR API ----------
    async function fetchColorName(hex){
        try{

            const cleanHex = hex.replace("#","");
            const response = await fetch(`https://www.thecolorapi.com/id?hex=${cleanHex}`);

            const data = await response.json();

            document.getElementById("colorName").textContent =
                "Color: " + data.name.value;

        }catch{

            document.getElementById("colorName").textContent = "Color: Unknown";

        }
    }


    // ---------- COLOR PICKER ----------
    function pickColor(e, fetchName=true){

        if(!imageLoaded) return;

        const rect = canvas.getBoundingClientRect();

        const clientX = e.touches ? e.touches[0].clientX : e.clientX;
        const clientY = e.touches ? e.touches[0].clientY : e.clientY;

        const x = ((clientX - rect.left)/rect.width)*canvas.width;
        const y = ((clientY - rect.top)/rect.height)*canvas.height;


        // --------- SAMPLE 5x5 PIXELS ---------
        const size = 5;
        const pixels = ctx.getImageData(x-2,y-2,size,size).data;

        let r=0,g=0,b=0;
        const count = size*size;

        for(let i=0;i<pixels.length;i+=4){
            r+=pixels[i];
            g+=pixels[i+1];
            b+=pixels[i+2];
        }

        r=Math.round(r/count);
        g=Math.round(g/count);
        b=Math.round(b/count);


        const hex="#"+((1<<24)+(r<<16)+(g<<8)+b).toString(16).slice(1).toUpperCase();

        colorPreview.style.backgroundColor = hex;


        // ---------- ZOOM LENS ----------
        const zoomSize=50;

        zoomLens.style.left=`${clientX-rect.left-zoomSize}px`;
        zoomLens.style.top=`${clientY-rect.top-zoomSize}px`;

        zoomLens.classList.remove("hidden");

        zoomLens.style.backgroundRepeat="no-repeat";

        zoomLens.style.backgroundSize=`${canvas.width*2}px ${canvas.height*2}px`;

        zoomLens.style.backgroundPosition=
            `-${x*2-zoomSize}px -${y*2-zoomSize}px`;


        if(fetchName){

            const normalized = normalizeColor(r,g,b);

            if(normalized){

                document.getElementById("colorName").textContent =
                    "Color: "+normalized;

            }else{

                fetchColorName(hex);

            }

        }
    }


    // ---------- DRAG EVENTS ----------
    let isMouseDown=false;

    canvas.addEventListener("mousedown", e=>{
        isMouseDown=true;
        pickColor(e);
    });

    canvas.addEventListener("mouseup", e=>{
        isMouseDown=false;
        pickColor(e);
        zoomLens.classList.add("hidden");
    });

    canvas.addEventListener("mouseleave", ()=>{
        isMouseDown=false;
        zoomLens.classList.add("hidden");
    });

    canvas.addEventListener("mousemove", e=>{
        if(isMouseDown) pickColor(e,false);
    });


    // ---------- TOUCH ----------
    canvas.addEventListener("touchstart", e=>{
        e.preventDefault();
        pickColor(e);
    },{passive:false});

    canvas.addEventListener("touchmove", e=>{
        e.preventDefault();
        pickColor(e,false);
    },{passive:false});

    canvas.addEventListener("touchend", e=>{
        e.preventDefault();
        zoomLens.classList.add("hidden");
    },{passive:false});
    </script>
</x-app-layout>