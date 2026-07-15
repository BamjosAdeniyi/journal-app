<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __($entry->title) }}
                </h2>
                @if ($entry->mood)
                    <span class="inline-block">Mood: </span>
                    <span
                        class="mt-2 text-gray-600
                        {{ $entry->mood === 'happy' ? 'text-green-500' : '' }}
                        {{ $entry->mood === 'neutral' ? 'text-gray-500' : '' }}
                        {{ $entry->mood === 'sad' ? 'text-blue-500' : '' }}
                        {{ $entry->mood === 'excited' ? 'text-yellow-500' : '' }}
                        {{ $entry->mood === 'stressed' ? 'text-red-500' : '' }}">
                        {{ ucfirst($entry->mood) }}
                        </sp>
                @endif
                @if ($entry->mood_emoji)
                    <span>{{ $entry->mood_emoji }}</span>
                @endif
                <div class="mt-2 text-sm text-gray-500">
                    Created {{ $entry->created_at->diffForHumans() }}
                </div>
            </div>
            <div class="flex gap-2 justify-end items-center">

                <a href="{{ route('entries.edit', $entry) }}"
                    class="px-5 py-4 bg-black text-white rounded-xl hover:opacity-90 transition">
                    Edit
                </a>

                <form action="{{ route('entries.destroy', $entry) }}" method="POST"
                    onsubmit="return confirm('Are you sure you want to delete this entry?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="px-5 py-4 bg-red-600 text-white rounded-xl hover:opacity-90 transition">
                        Delete
                    </button>
                </form>
            </div>

        </div>
    </x-slot>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if ($entry->content)
                        <p class="text-gray-600 justify-center">
                            {{ $entry->content }}
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
