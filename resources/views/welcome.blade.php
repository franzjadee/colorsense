<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Dashboard Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                <!-- {{-- Last Game Played --}}
                <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                    <img src="{{ $lastGame?->game->image }}" class="w-full h-40 object-cover" alt="{{ $lastGame?->game->title }}">
                    <div class="p-4">
                        <h3 class="font-semibold text-lg mb-2">Last Game Played</h3>
                        @if($lastGame)
                            <p class="text-gray-700">{{ $lastGame->game->title }}</p>
                            <p class="text-gray-500 text-sm">Score: {{ $lastGame->score }}</p>
                            <a href="{{ route('games.show', $lastGame->game->key) }}" class="mt-2 inline-block px-3 py-1 bg-blue-500 text-white text-sm rounded">Play Again</a>
                        @else
                            <p class="text-gray-700">You haven't played any games yet.</p>
                        @endif
                    </div>
                </div> -->

                {{-- Last Test Completed --}}
                <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                    <img src="{{ $lastTest?->game->image }}" class="w-full h-40 object-cover" alt="{{ $lastTest?->game->title }}">
                    <div class="p-4">
                        <h3 class="font-semibold text-lg mb-2">Last Test Completed</h3>
                        @if($lastTest)
                            <p class="text-gray-700">{{ $lastTest->game->title }}</p>
                            <p class="text-gray-500 text-sm">Score: {{ $lastTest->score }}</p>
                            <a href="{{ route('games.show', $lastTest->game->key) }}" class="mt-2 inline-block px-3 py-1 bg-green-500 text-white text-sm rounded">Try Again</a>
                        @else
                            <p class="text-gray-700">You haven't completed any tests yet.</p>
                        @endif
                    </div>
                </div>

                {{-- Newest Learning Module --}}
                <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                    <div class="p-4">
                        <h3 class="font-semibold text-lg mb-2">Newest Learning Module</h3>
                        @if($newestModule)
                            <p class="text-gray-700">{{ $newestModule->title }}</p>
                            <p class="text-gray-500 text-sm">{{ Str::limit($newestModule->description, 80) }}</p>
                            <div class="mt-2 space-x-2">
                                @if($newestModule->pdf_path)
                                    <a href="{{ Storage::url($newestModule->pdf_path) }}" target="_blank" class="inline-block px-3 py-1 bg-indigo-500 text-white text-sm rounded">View PDF</a>
                                @endif
                            </div>
                        @else
                            <p class="text-gray-700">No modules available yet.</p>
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

                {{-- Recent Activity --}}
                <div class="bg-white shadow-sm rounded-lg overflow-hidden lg:col-span-2">
                    <div class="p-4">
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
