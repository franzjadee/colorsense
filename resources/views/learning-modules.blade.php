@php
    use Illuminate\Support\Str;
@endphp

<x-app-layout>

    @auth
    @if(auth()->user()->isAdmin())
                <div class="flex justify-between items-center">   

                    <div class="fixed bottom-4 right-40 px-3 py-1 z-50">
                        <button
                            @click="window.dispatchEvent(new CustomEvent('open-modal',{ detail:'upload-module-modal'}))"
                            class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">
                            + Upload Module
                        </button>
                    </div>
            
                </div>
    @endif
    @endauth

    @auth
    @if(auth()->user()->isAdmin())

    <x-modal name="upload-module-modal">

        <div class="p-6">

            <h3 class="text-lg font-bold mb-4">
                Upload Module
            </h3>

            <form
                method="POST"
                action="{{ route('modules.store') }}"
                enctype="multipart/form-data">

                @csrf

                {{-- Title --}}
                <input
                    type="text"
                    name="title"
                    placeholder="Title"
                    required
                    class="w-full mb-3 border rounded p-2"
                >

                {{-- Description --}}
                <textarea
                    name="description"
                    placeholder="Description"
                    class="w-full mb-3 border rounded p-2"
                ></textarea>

                {{-- Source --}}
                <input
                    type="text"
                    name="source"
                    placeholder="Source (optional)"
                    class="w-full mb-3 border rounded p-2"
                >

                {{-- File Upload --}}
                <div x-data="{ fileName: 'No file chosen' }" class="mb-4">

                    <label
                        class="flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 cursor-pointer">

                        <span>Upload PDF</span>

                        <input
                            type="file"
                            name="pdf"
                            accept="application/pdf"
                            class="hidden"
                            @change="fileName = $event.target.files.length ? $event.target.files[0].name : 'No file chosen'"
                        >

                    </label>

                    <p
                        x-text="fileName"
                        class="mt-1 text-sm text-white">
                    </p>

                </div>

                {{-- Buttons --}}
                <div class="flex justify-end gap-2">

                    <button
                        type="button"
                        @click="$dispatch('close-modal','upload-module-modal')"
                        class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        Upload
                    </button>

                </div>

            </form>

        </div>

    </x-modal>

    @endif
    @endauth

    <div class="py-12">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">

            @forelse($modules as $module)

            {{-- MODULE CARD --}}
            <div class="relative bg-white shadow-sm rounded-lg p-6 hover:shadow-lg transition">

                @auth
                @if(auth()->user()->isAdmin())

                <div x-data="{ open:false }" class="absolute top-2 right-2">

                    <button
                        @click="open=!open"
                        class="p-1 rounded-full">

                        <svg
                            class="w-5 h-5 text-black"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l.286.875a1 1 0 00.95.69h.912c.969 0 1.371 1.24.588 1.81l-.737.547a1 1 0 00-.364 1.118l.287.875c.3.921-.755 1.688-1.538 1.118l-.737-.547a1 1 0 00-1.176 0l-.737.547c-.783.57-1.838-.197-1.538-1.118l.287-.875a1 1 0 00-.364-1.118l-.737-.547c-.783-.57-.38-1.81.588-1.81h.912a1 1 0 00.95-.69l.286-.875z"
                            />

                        </svg>

                    </button>

                    <div
                        x-show="open"
                        @click.away="open=false"
                        class="absolute right-0 mt-2 w-28 bg-white border rounded shadow-lg z-50">

                        <button
                            @click="$dispatch('open-modal','edit-module-modal-{{ $module->id }}')"
                            class="block w-full text-left px-4 py-2 text-sm hover:bg-gray-100">
                            Edit
                        </button>

                        <button
                            @click="$dispatch('open-modal','delete-module-modal-{{ $module->id }}')"
                            class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                            Delete
                        </button>

                    </div>

                </div>

                @endif
                @endauth

                <h3 class="text-lg font-bold text-black mb-2">
                    {{ $module->title }}
                </h3>

                @if($module->description)
                    <p class="text-gray-600 text-black text-sm mb-3">
                        {{ Str::limit($module->description,120) }}
                    </p>
                @endif

                <div class="flex gap-2 mb-2">

                    <a
                        href="{{ route('modules.view', $module->id) }}"
                        target="_blank"
                        class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        View PDF
                    </a>

                </div>

                @if($module->source)
                    <p class="text-sm text-black italic">
                        Source: {{ $module->source }}
                    </p>
                @endif

                <x-modal name="edit-module-modal-{{ $module->id }}">

                    <div class="p-6">

                        <h3 class="text-lg font-bold mb-4">
                            Edit Module
                        </h3>

                        <form
                            method="POST"
                            action="{{ route('modules.update',$module) }}"
                            enctype="multipart/form-data">

                            @csrf
                            @method('PUT')

                            <input
                                type="text"
                                name="title"
                                value="{{ $module->title }}"
                                required
                                class="w-full mb-3 border rounded p-2">

                            <textarea
                                name="description"
                                class="w-full mb-3 border rounded p-2">{{ $module->description }}</textarea>

                            <input
                                type="text"
                                name="source"
                                value="{{ $module->source }}"
                                class="w-full mb-3 border rounded p-2">

                            <div class="flex justify-end gap-2">

                                <button
                                    type="button"
                                    @click="$dispatch('close-modal','edit-module-modal-{{ $module->id }}')"
                                    class="px-4 py-2 bg-gray-300 rounded">
                                    Cancel
                                </button>

                                <button
                                    type="submit"
                                    class="px-4 py-2 bg-blue-600 text-white rounded">
                                    Save
                                </button>

                            </div>

                        </form>

                    </div>

                </x-modal>

                <x-modal name="delete-module-modal-{{ $module->id }}">

                <form
                    method="POST"
                    action="{{ route('modules.destroy',$module) }}"
                    class="p-6">

                    @csrf
                    @method('DELETE')

                    <h3 class="text-lg font-bold mb-4 text-red-600">
                        Delete Module
                    </h3>

                    <p class="mb-6">
                        Are you sure you want to delete
                        <strong>{{ $module->title }}</strong>?
                    </p>

                    <div class="flex justify-end gap-2">

                        <button
                            type="button"
                            @click="$dispatch('close-modal','delete-module-modal-{{ $module->id }}')"
                            class="px-4 py-2 bg-gray-300 rounded">
                            Cancel
                        </button>

                        <button
                            type="submit"
                            class="px-4 py-2 bg-red-600 text-white rounded">
                            Yes, Delete
                        </button>

                    </div>

                </form>

            </x-modal>

            </div>

            @empty

            <div class="col-span-3 text-center text-gray-500">
                No learning modules available yet.
            </div>

            @endforelse

        </div>

    </div>

    @if(request('open') === 'upload')

    <script>

        window.addEventListener('load', () => {

            window.dispatchEvent(
                new CustomEvent('open-modal', {
                    detail: 'upload-module-modal'
                })
            );

            const url = new URL(window.location);
            url.searchParams.delete('open');

            window.history.replaceState(
                {},
                document.title,
                url.pathname
            );

        });

    </script>

    @endif

</x-app-layout>