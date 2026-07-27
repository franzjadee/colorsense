<x-app-layout>
    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">

        <h1 class="text-3xl font-bold mb-6 text-white">Admin Dashboard</h1>

        {{-- Stats Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 mb-8">
            <div class="p-5 bg-white shadow rounded-lg flex flex-col items-start">
                <div class="text-gray-500 text-sm">Users</div>
                <div class="text-2xl font-bold text-gray-800 mt-1">{{ $totalUsers }}</div>
            </div>
            <div class="p-5 bg-white shadow rounded-lg flex flex-col items-start">
                <div class="text-gray-500 text-sm">Modules</div>
                <div class="text-2xl font-bold text-gray-800 mt-1">{{ $totalModules }}</div>
            </div>
            <div class="p-5 bg-white shadow rounded-lg flex flex-col items-start">
                <div class="text-gray-500 text-sm">Games</div>
                <div class="text-2xl font-bold text-gray-800 mt-1">{{ $totalGames }}</div>
            </div>
            <div class="p-5 bg-white shadow rounded-lg flex flex-col items-start">
                <div class="text-gray-500 text-sm">Tests</div>
                <div class="text-2xl font-bold text-gray-800 mt-1">{{ $totalTests }}</div>
            </div>
        </div>

        {{-- Main Content Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- Latest Test --}}
            <div class="bg-white text-black shadow rounded-lg p-6">
                <h2 class="text-xl font-bold mb-4">Latest Test Taken</h2>

                @if($latestTest)
                <div class="space-y-2">
                    <p><span class="font-semibold">User:</span> {{ $latestTest->user->name }}</p>
                    <p><span class="font-semibold">Test:</span> {{ $latestTest->game->title }}</p>
                    <p><span class="font-semibold">Score:</span> {{ $latestTest->score }}</p>
                    <p><span class="font-semibold">Taken at:</span> {{ $latestTest->created_at->format('M d, Y H:i') }}</p>
                </div>
                @else
                <p class="">No tests have been taken yet.</p>
                @endif
            </div>

            {{-- Quick Links / Actions --}}
            <div class="bg-white shadow text-grey-600 rounded-lg p-6">
                <h2 class="text-xl font-bold mb-4">Quick Actions</h2>
                <div class="flex flex-col space-y-3">
                    <a href="{{ route('admin.users') }}" class="px-4 py-2 bg-blue-600 text-white rounded shadow hover:bg-blue-700 transition">
                        Manage Users
                    </a>
                    <a href="{{ route('learning-modules', ['open' => 'upload']) }}" 
                    class="px-4 py-2 bg-green-600 text-white rounded shadow hover:bg-green-700 transition">
                        Add New Module
                    </a>
                </div>
            </div>

        </div>

        {{-- Optional: Recent Users or Modules Table --}}
        <div class="mt-8 bg-white shadow rounded-lg p-6">
            <h2 class="text-xl font-bold mb-4 text-grey-600">Recent Users</h2>
            <table class="min-w-full border text-left">
                <thead>
                    <tr class="uppercase text-sm">
                        <th class="px-4 py-2 border-b">Name</th>
                        <th class="px-4 py-2 border-b">Email</th>
                        <th class="px-4 py-2 border-b">Role</th>
                        <th class="px-4 py-2 border-b">Joined</th>
                    </tr>
                </thead>
                <tbody class="">
                    @foreach(App\Models\User::latest()->take(5)->get() as $user)
                    <tr class="hover:bg-black/10">
                        <td class="px-4 py-2 border-b">{{ $user->name }}</td>
                        <td class="px-4 py-2 border-b">{{ $user->email }}</td>
                        <td class="px-4 py-2 border-b capitalize">{{ $user->role }}</td>
                        <td class="px-4 py-2 border-b">{{ $user->created_at->format('M d, Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</x-app-layout>