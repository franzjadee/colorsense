<x-app-layout>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <h1 class="text-3xl font-bold mb-6 text-white">Dashboard</h1>

            {{-- Dashboard Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                {{-- Last Test Completed --}}
                <div class="bg-white shadow-sm rounded-lg overflow-hidden">

                    @if($lastTest?->game?->image)
                        <img src="{{ $lastTest->game->image }}"
                            class="w-full h-40 object-cover"
                            alt="{{ $lastTest->game->title }}">
                    @else
                        <div class="w-full h-40 flex items-center justify-center text-black text-sm">
                            No test results found
                        </div>
                    @endif

                    <div class="p-4 text-black">
                        <h3 class="font-semibold text-lg mb-2">Last Test Completed</h3>

                        @if($lastTest)
                            <p class="">{{ $lastTest->game->title }}</p>
                            <p class=" text-sm">Score: {{ $lastTest->score }}</p>

                            <a href="{{ route('games.show', $lastTest->game->key) }}"
                            class="mt-2 inline-block px-3 py-1 bg-green-500 text-white text-sm rounded">
                            Try Again
                            </a>
                        @else
                            <p class="text-gray-700 text-center">You haven't completed any tests yet.</p>
                        @endif
                    </div>

                </div>

                {{-- Newest Learning Module --}}
                <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                    <div class="p-4 text-black">
                        <h3 class="font-semibold text-lg mb-2">Newest Learning Module</h3>
                        @if($newestModule)
                            <p class="">{{ $newestModule->title }}</p>
                            <p class=" text-sm">{{ Str::limit($newestModule->description, 80) }}</p>
                            <div class="mt-2 space-x-2">
                                @if($newestModule->pdf_path)
                                    <a href="{{ Storage::url($newestModule->pdf_path) }}" target="_blank" class="inline-block px-3 py-1 bg-indigo-500 text-white text-sm rounded">View PDF</a>
                                @endif
                            </div>
                        @else
                            <p class="text-white">No modules available yet.</p>
                        @endif
                    </div>
                </div>

                {{-- Tip of the Day --}}
                <div class="bg-blue-100 shadow-sm rounded-lg overflow-hidden">
                    <div class="p-4">
                        <h3 class="font-semibold text-lg mb-2">Tip of the Day</h3>
                        <p class="text-gray-800">{{ $randomTip }}</p>
                    </div>
                </div>

                {{-- Latest Test Notes --}}
                <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                    <div class="p-4 text-center text-black">
                        <h3 class="font-semibold text-lg mb-2">Latest Test Notes</h3>

                        @if($lastTest)
                            <button
                                @click="$dispatch('open-modal', 'latest-test-notes-modal')"
                                class="mt-2 inline-block px-4 py-2 bg-indigo-500 text-white text-sm rounded hover:bg-indigo-600">
                                View Notes
                            </button>
                        @else
                            <p class="text-white text-sm">No tests completed yet.</p>
                        @endif
                    </div>
                </div>

                <x-modal name="latest-test-notes-modal" :show="false">
                    <div class="p-6 text-center" x-data="{ notes: '{{ $lastTest?->notes ?? '' }}' }">
                        <h3 class="text-lg font-semibold mb-4">Notes for {{ $lastTest?->game->title ?? 'Latest Test' }}</h3>

                        <div class="text-gray-700 mb-4">
                            <template x-if="notes">
                                <p x-text="notes"></p>
                            </template>
                            <template x-if="!notes">
                                <p class="italic text-gray-500">Please wait until your latest test has been reviewed.</p>
                            </template>
                        </div>

                        <div class="mt-4 flex justify-center">
                            <button
                                @click="$dispatch('close-modal', 'latest-test-notes-modal')"
                                class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600"
                            >
                                Close
                            </button>
                        </div>
                    </div>
                </x-modal>

                {{-- Recent Activity --}}
                <div class="bg-white shadow-sm rounded-lg overflow-hidden lg:col-span-2">
                    <div class="p-4 text-black">
                        <h3 class="font-semibold text-lg mb-2">Recent Activity</h3>
                        @if($recentActivity->count())
                            <ul class="divide-y divide-gray-200">
                                @foreach($recentActivity as $activity)
                                    <li class="py-2 flex justify-between">
                                        <span>{{ $activity->game->title }}</span>
                                        <span class="bg-blue-100 text-blue-800 px-2 py-0.5 rounded text-sm">{{ $activity->score }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-gray-700">No recent activity yet.</p>
                        @endif
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
