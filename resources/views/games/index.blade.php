<x-app-layout>
    <x-slot name="header">
        <div class="flex gap-6 border-b pb-2">
            <a href="{{ route('games', ['type' => 'games']) }}"
            class="text-lg font-semibold {{ $type === 'games' ? 'text-blue-600 border-b-2 border-blue-600 pb-1' : 'text-gray-800' }}">
                Games
            </a>

            <a href="{{ route('games', ['type' => 'tests']) }}"
            class="text-lg font-semibold {{ $type === 'tests' ? 'text-blue-600 border-b-2 border-blue-600 pb-1' : 'text-gray-800' }}">
                Tests
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
           @foreach($games as $game)
                <x-game-card 
                    :title="$game->title" 
                    :description="$game->description" 
                    :image="$game->image" 
                    :slug="$game->key" 
                />
            @endforeach
        </div>
    </div>
</x-app-layout>