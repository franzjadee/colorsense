<x-app-layout>
    <div 
        x-data='leaderboard(@json($scores), @json($games), {{ $game->game_id }})'
        class="max-w-6xl mx-auto px-6 py-10"
    >

        <!-- Title -->
        <h1 class="text-3xl font-bold mb-8 text-gray-800">
            Leaderboard
        </h1>

        <!-- Controls -->
        <div class="bg-white shadow-sm rounded-lg p-6 mb-8 border">

            <div class="flex flex-wrap gap-6 items-end">

                <!-- Game Select -->
                <div class="flex flex-col">
                    <label class="text-sm font-semibold text-gray-600 mb-1">
                        Game
                    </label>
                    <select 
                        x-model="selectedGame" 
                        class="border rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    >
                        <template x-for="game in games" :key="game.game_id">
                            <option :value="game.game_id" x-text="game.title"></option>
                        </template>
                    </select>
                </div>

                <!-- Sort -->
                <div class="flex flex-col">
                    <label class="text-sm font-semibold text-gray-600 mb-1">
                        Sort
                    </label>
                    <select 
                        x-model="sortOrder" 
                        class="border rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    >
                        <option value="desc">High → Low</option>
                        <option value="asc">Low → High</option>
                    </select>
                </div>

                <!-- Search -->
                <div class="flex flex-col flex-1 min-w-[200px]">
                    <label class="text-sm font-semibold text-gray-600 mb-1">
                        Search User
                    </label>
                    <input 
                        type="text"
                        x-model="searchQuery"
                        placeholder="Type a name..."
                        class="border rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none w-full"
                    >
                </div>

            </div>
        </div>

        <!-- Table Card -->
        <div class="bg-white shadow-sm rounded-lg border overflow-hidden">
            <table class="min-w-full text-sm text-gray-700">

                <thead class="bg-gray-50 border-b">
                    <tr class="text-left uppercase text-xs tracking-wider text-gray-500">
                        <th class="px-6 py-4 w-16 text-center">#</th>
                        <th class="px-6 py-4 w-48">Name</th>
                        @auth
                                @if(auth()->user()->isAdmin())
                        <th class="px-6 py-4 w-48">Username</th>
                                @endif
                        @endauth
                        <th class="px-6 py-4 text-center w-32">Score</th>
                        <th class="px-6 py-4 text-right w-48">Date</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    <template x-for="(entry, index) in paginatedScores" :key="entry.id">
                        <tr class="hover:bg-gray-50 transition">

                            <!-- Rank -->
                            <td class="px-6 py-4 text-center font-medium text-gray-900"
                                x-text="index + 1 + ((page - 1) * perPage)">
                            </td>

                            <!-- Full Name -->
                            <td class="px-6 py-4"
                                x-text="entry.user?.name">
                            </td>

                            @auth
                                @if(auth()->user()->isAdmin())
                            <!-- Username -->
                            <td class="px-6 py-4 text-gray-600"
                                x-text="entry.user?.username">
                            </td>
                                @endif
                            @endauth

                            <!-- Score -->
                            <td class="px-6 py-4 text-center font-semibold text-blue-600"
                                x-text="entry.score">
                            </td>

                            <!-- Date -->
                            <td class="px-6 py-4 text-right text-gray-500"
                                x-text="formatDate(entry.created_at)">
                            </td>

                        </tr>
                    </template>

                    <template x-if="paginatedScores.length === 0">
                        <tr>
                            <td colspan="5" class="text-center py-10 text-gray-400">
                                No scores found.
                            </td>
                        </tr>
                    </template>

                </tbody>

            </table>
        </div>

        <!-- Pagination -->
        <div class="flex justify-between items-center mt-6">

            <button 
                @click="prevPage"
                :disabled="page === 1"
                class="px-4 py-2 bg-gray-200 rounded-md hover:bg-gray-300 disabled:opacity-40 disabled:cursor-not-allowed transition"
            >
                Previous
            </button>

            <div class="text-sm text-gray-600">
                Page <span class="font-semibold" x-text="page"></span>
                of
                <span class="font-semibold" x-text="totalPages"></span>
            </div>

            <button 
                @click="nextPage"
                :disabled="page === totalPages"
                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 disabled:opacity-40 disabled:cursor-not-allowed transition"
            >
                Next
            </button>

        </div>

    </div>
</x-app-layout>


<script>
function leaderboard(scores, games, currentGameId) {
    return {

        // Data
        scores: Array.isArray(scores) ? scores : [],
        games: Array.isArray(games) ? games : [],
        selectedGame: currentGameId,
        sortOrder: 'desc',
        searchQuery: '',
        page: 1,
        perPage: 10,

        // Filtered & sorted scores
        get filteredScores() {
            let filtered = this.scores.filter(s =>
                s.game_id == this.selectedGame
            );

            if (this.searchQuery.trim() !== '') {
                filtered = filtered.filter(s =>
                    s.user?.name?.toLowerCase().includes(this.searchQuery.toLowerCase())
                );
            }

            filtered.sort((a, b) => {
                return this.sortOrder === 'desc'
                    ? b.score - a.score
                    : a.score - b.score;
            });

            return filtered;
        },

        // Pagination
        get totalPages() {
            return Math.max(1, Math.ceil(this.filteredScores.length / this.perPage));
        },

        get paginatedScores() {
            const start = (this.page - 1) * this.perPage;
            return this.filteredScores.slice(start, start + this.perPage);
        },

        nextPage() {
            if (this.page < this.totalPages) this.page++;
        },

        prevPage() {
            if (this.page > 1) this.page--;
        },

        formatDate(date) {
            return new Date(date).toLocaleString();
        }
    }
}
</script>