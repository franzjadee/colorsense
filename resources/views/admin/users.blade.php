<x-app-layout>
    <div class="max-w-6xl mx-auto px-6 py-10" x-data="userHistory()">

        <h1 class="text-3xl font-bold mb-4 text-white">Registered Users</h1>

        <!-- Search -->
        <form method="GET" class="mb-6">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search by name or email..."
                class="border border-gray-300 rounded p-2 w-full sm:w-96"
            >
        </form>

        <!-- Users Table -->
        <div class="bg-white shadow-sm rounded-lg border overflow-hidden">
            <table class="min-w-full text-sm text-black">
                <thead class="border-b">
                    <tr class="text-left uppercase text-xs tracking-wider">
                        <th class="px-6 py-4 w-16 text-center">#</th>
                        <th class="px-6 py-4 w-48">Name</th>
                        <th class="px-6 py-4 w-64">Email</th>
                        <th class="px-6 py-4 text-right w-48">Joined</th>
                        <th class="px-6 py-4 text-right w-32">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @forelse($users as $index => $user)
                        <tr class="hover:bg-black/10 transition">
                            <td class="px-6 py-4 text-center font-medium">
                                {{ $users->firstItem() + $index }}
                            </td>
                            <td class="px-6 py-4">{{ $user->name }}</td>
                            <td class="px-6 py-4">{{ $user->email }}</td>
                            <td class="px-6 py-4 text-right">
                                {{ $user->created_at->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4 text-right text-white flex justify-end gap-2">
                                <button
                                    @click="openHistory({{ $user->id }}, '{{ $user->name }}')"
                                    class="px-3 py-1 bg-blue-500 rounded hover:bg-blue-600"
                                >
                                    View History
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-10 text-gray-400">
                                No registered users.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $users->withQueryString()->links() }}
        </div>

        <!-- History Modal -->
        <x-modal name="history-modal" :show="false">
            <div class="p-6">
                <h2 class="text-xl font-bold mb-4">
                    Test History: <span x-text="userName"></span>
                </h2>

                <div class="space-y-4 max-h-96 overflow-y-auto">
                    <template x-for="test in tests" :key="test.id">
                        <div class="border rounded p-4 bg-gray-50">
                            <div class="flex justify-between mb-2">
                                <div>
                                    <strong x-text="test.game_title"></strong>
                                </div>
                                <div class="text-sm text-gray-400" x-text="test.created_at"></div>
                            </div>

                            <textarea
                                x-model="test.notes"
                                placeholder="Add notes..."
                                class="w-full border rounded p-2 text-sm"
                            ></textarea>

                            <div class="mt-2 flex gap-2">
                                <button
                                    @click="saveNotes(test)"
                                    class="px-3 py-1 bg-green-500 text-white rounded hover:bg-green-600"
                                >
                                    Save Notes
                                </button>

                                <button
                                    @click="viewResults(test)"
                                    class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600"
                                >
                                    View Results
                                </button>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="mt-6 text-center">
                    <button
                        @click="$dispatch('close-modal','history-modal')"
                        class="px-4 py-2 bg-gray-500 text-white rounded"
                    >
                        Close
                    </button>
                </div>
            </div>
        </x-modal>

        <!-- Results Modal -->
        <x-modal name="result-modal" :show="false">
            <div class="p-6">
                <h2 class="text-xl font-bold mb-4">Test Result</h2>

                <!-- Ishihara Test Display -->
                <div x-show="currentResult.results">
                    <p><strong>Total Plates:</strong> <span x-text="currentResult.total"></span></p>
                    <p><strong>Vision:</strong> <span x-text="currentResult.vision"></span></p>
                    <p><strong>Correct:</strong> <span x-text="currentResult.correct"></span></p>

                    <h3 class="mt-4 font-semibold">Results:</h3>
                    <div class="grid grid-cols-3 gap-2">
                        <template x-for="r in currentResult.results" :key="r.correctPlate + r.userAnswer">
                            <div class="border rounded p-2 text-center" :class="r.correct ? 'bg-green-50' : 'bg-red-50'">
                                <div><strong>Answer:</strong> <span x-text="r.userAnswer ?? '-'"></span></div>
                                <div><strong>Correct Answer:</strong> <span x-text="r.correctPlate"></span></div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Other Test Display -->
                <div x-show="!currentResult.results">
                    <p x-show="currentResult.vision">
                        <strong>Vision:</strong> <span x-text="currentResult.vision"></span>
                    </p>

                    <p x-show="currentResult.error">
                        <strong>Error:</strong> <span x-text="currentResult.error"></span>
                    </p>

                    <p x-show="currentResult.axis">
                        <strong>Axis:</strong> <span x-text="currentResult.axis"></span>
                    </p>

                    <!-- D15 Test Display -->
                    <div x-show="currentResult.order" class="mt-4 flex justify-center">
                        <canvas id="d15Canvas" width="420" height="420" class="border rounded bg-white"></canvas>
                    </div>
                </div>

                <!-- Close Button -->
                <div class="mt-6 text-center">
                    <button
                        @click="$dispatch('close-modal','result-modal')"
                        class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600"
                    >
                        Close
                    </button>
                </div>
            </div>
        </x-modal>

    </div>

    <!-- Alpine Component -->
    <script>
        function userHistory() {
            return {
                userId: null,
                userName: '',
                tests: [],
                currentResult: {},

                openHistory(id, name) {
                    this.userId = id;
                    this.userName = name;
                    this.load();
                    this.$dispatch('open-modal', 'history-modal');
                },

                load() {
                    fetch(`/admin/users/${this.userId}/history`)
                        .then(r => r.json())
                        .then(data => {
                            this.tests = data;
                        });
                },

                saveNotes(test) {
                    fetch(`/admin/tests/${test.id}/notes`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ notes: test.notes })
                    })
                    .then(() => toast('Notes saved', 'success'))
                    .catch(() => toast('Save failed', 'error'));
                },

                viewResults(test) {
                    let testData = typeof test.data === 'string' ? JSON.parse(test.data) : test.data;
                    this.currentResult = testData;

                    this.$dispatch('open-modal', 'result-modal');

                    if (testData.order) {
                        this.$nextTick(() => drawResult(testData.order));
                    }
                }
            }
        }
    </script>

    <!-- Toast System -->
    <script>
        function toastSystem(){ 
            return {
                toasts: [],
                show(data){
                    const id = Date.now();
                    this.toasts.push({ id, message: data.message, type: data.type ?? "success", visible: true });
                    setTimeout(() => this.remove(id), 3000);
                },
                remove(id){ this.toasts = this.toasts.filter(t => t.id !== id); }
            }
        }

        function toast(message, type="success"){
            window.dispatchEvent(new CustomEvent('toast', { detail: { message, type } }));
        }
    </script>

    <script>
function drawResult(order) {
    const canvas = document.getElementById("d15Canvas");
    if (!canvas) return;

    const ctx = canvas.getContext("2d");

    const centerX = 210;
    const centerY = 210;
    const radius = 160;

    ctx.clearRect(0, 0, canvas.width, canvas.height);

    function drawAxis(angle, color) {
        const rad = (angle - 90) * Math.PI / 180;
        const x1 = centerX + Math.cos(rad) * radius;
        const y1 = centerY + Math.sin(rad) * radius;
        const x2 = centerX - Math.cos(rad) * radius;
        const y2 = centerY - Math.sin(rad) * radius;

        ctx.beginPath();
        ctx.moveTo(x1, y1);
        ctx.lineTo(x2, y2);
        ctx.strokeStyle = color;
        ctx.lineWidth = 1;
        ctx.stroke();
    }

    // Draw confusion axes
    drawAxis(15, "red");
    drawAxis(75, "green");
    drawAxis(135, "blue");

    // Generate points
    const correctOrder = order.slice().sort((a,b)=>a-b); // optional adjustment
    let points = [];
    for (let i = 0; i < correctOrder.length; i++) {
        const angle = (i / correctOrder.length) * Math.PI * 2 - Math.PI/2;
        const x = centerX + Math.cos(angle) * radius;
        const y = centerY + Math.sin(angle) * radius;
        points.push({ x, y });
    }

    // Draw user line
    ctx.beginPath();
    const firstIndex = correctOrder.indexOf(order[0]);
    ctx.moveTo(points[firstIndex].x, points[firstIndex].y);
    for (let i = 1; i < order.length; i++) {
        const idx = correctOrder.indexOf(order[i]);
        ctx.lineTo(points[idx].x, points[idx].y);
    }
    ctx.strokeStyle = "black";
    ctx.lineWidth = 2;
    ctx.stroke();

    // Draw caps
    for (let i = 0; i < correctOrder.length; i++) {
        const hue = correctOrder[i];
        const x = points[i].x;
        const y = points[i].y;
        ctx.beginPath();
        ctx.arc(x, y, 12, 0, Math.PI*2);
        ctx.fillStyle = `hsl(${hue},70%,50%)`;
        ctx.fill();
        ctx.strokeStyle = "#000";
        ctx.stroke();
    }
}
</script>

    <div
        x-data="toastSystem()"
        x-on:toast.window="show($event.detail)"
        class="fixed bottom-24 left-1/2 -translate-x-1/2 flex flex-col items-center space-y-2"
    >
        <template x-for="toast in toasts" :key="toast.id">
            <div
                x-show="toast.visible"
                x-transition.opacity.duration.500ms
                class="flex items-center gap-3 px-4 py-3 rounded-lg shadow-lg text-white"
                :class="{
                    'bg-green-600': toast.type === 'success',
                    'bg-red-600': toast.type === 'error',
                    'bg-blue-600': toast.type === 'info',
                    'bg-yellow-500': toast.type === 'warning'
                }"
            >
                <span x-text="toast.message"></span>
            </div>
        </template>
    </div>
</x-app-layout>