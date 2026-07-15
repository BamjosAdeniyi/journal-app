<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Journal Entries') }}
                </h2>
                <p class="mt-2 text-gray-600">
                    Capture your thoughts and experiences.
                </p>
                <p class="mt-2 text-gray-600">
                    Mood Legend:
                    <span class="inline-block w-3 h-3 bg-green-500 rounded-full mr-1"></span> Happy
                    <span class="inline-block w-3 h-3 bg-gray-500 rounded-full mr-1 ml-2"></span> Neutral
                    <span class="inline-block w-3 h-3 bg-blue-500 rounded-full mr-1 ml-2"></span> Sad
                    <span class="inline-block w-3 h-3 bg-yellow-500 rounded-full mr-1 ml-2"></span> Excited
                    <span class="inline-block w-3 h-3 bg-red-500 rounded-full mr-1 ml-2"></span> Stressed
                </p>
            </div>
            <div>
                <a href="{{ route('entries.create') }}"
                    class="px-5 py-4 bg-black text-white rounded-xl hover:opacity-90 transition">
                    New Entry
                </a>
            </div>
        </div>
    </x-slot>
    <div class="py-6 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="p-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <form method="GET" class="mb-8 mt-6">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search entries..."
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 bg-white">
                </form>
                <div class="flex gap-2 mb-8">
                    <a href="{{ route('entries.index', ['sort' => 'newest', 'search' => request('search')]) }}"
                        class="px-4 py-2 bg-white border rounded-xl">
                        Newest
                    </a>

                    <a href="{{ route('entries.index', ['sort' => 'oldest', 'search' => request('search')]) }}"
                        class="px-4 py-2 bg-white border rounded-xl">
                        Oldest
                    </a>

                    <a href="{{ route('entries.index', ['sort' => 'title_asc', 'search' => request('search')]) }}"
                        class="px-4 py-2 bg-white border rounded-xl">
                        A-Z
                    </a>

                    <a href="{{ route('entries.index', ['sort' => 'title_desc', 'search' => request('search')]) }}"
                        class="px-4 py-2 bg-white border rounded-xl">
                        Z-A
                    </a>
                </div>

                @if ($entries->isEmpty())
                    @if (request('search'))
                        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-12 text-center">
                            <h2 class="text-xl font-semibold text-gray-800 mb-2">
                                No entries match Laravel relationship
                            </h2>
                        </div>
                    @else
                        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-12 text-center">
                            <h2 class="text-xl font-semibold text-gray-800 mb-2">
                                No entries yet
                            </h2>

                            <p class="text-gray-500 mb-6">
                                Create your first entry to get started.
                            </p>

                            <a href="{{ route('entries.create') }}"
                                class="inline-block px-5 py-3 bg-black text-white rounded-xl">
                                Create First Entry
                            </a>
                        </div>
                    @endif
                @else
                    <div class="space-y-4">
                        @foreach ($entries as $entry)
                            <div
                                class="bg-white rounded-2xl shadow-sm p-6 hover:shadow-md transition border
                                        {{ $entry->mood === 'happy' ? 'border-l-4 border-green-500' : '' }}
                                        {{ $entry->mood === 'neutral' ? 'border-l-4 border-gray-500' : '' }}
                                        {{ $entry->mood === 'sad' ? 'border-l-4 border-blue-500' : '' }}
                                        {{ $entry->mood === 'excited' ? 'border-l-4 border-yellow-500' : '' }}
                                        {{ $entry->mood === 'stressed' ? 'border-l-4 border-red-500' : '' }}">
                                <a href="{{ route('entries.show', $entry) }}">
                                    <h2 class="text-xl font-semibold text-gray-900">
                                        {{ $entry->title }}
                                        {{ $entry->mood_emoji }}
                                    </h2>

                                    <p class="text-gray-600 mt-2">
                                        {{ Str::limit($entry->content, 150) }}
                                    </p>

                                    <div class="flex justify-between items-center mt-4 text-sm text-gray-500">
                                        {{ $entry->created_at->diffForHumans() }}
                                        <form action="{{ route('entries.destroy', $entry) }}" method="POST"
                                            class="inline">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="text-sm text-red-600 hover:text-red-800"
                                                onclick="return confirm('Delete this entry?')">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
                <div class="mt-8">
                    {{ $entries->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
