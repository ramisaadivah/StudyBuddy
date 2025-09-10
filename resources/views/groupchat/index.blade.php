<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Group Chats') }}
        </h2>
    </x-slot>

    <!-- Full page pastel background -->
    <div class="min-h-screen bg-gradient-to-br from-pink-50 via-pink-100 to-pink-50 dark:from-pink-900 dark:via-pink-800 dark:to-pink-900 py-6 px-4 sm:px-6 lg:px-8">

        <!-- Create Group Button -->
        <div class="mb-6 flex justify-end">
            <a href="{{ route('groupchats.create') }}"
               class="inline-block bg-pink-200 hover:bg-pink-300 text-pink-900 font-semibold px-4 py-2 rounded shadow transition">
                + Create Group
            </a>
        </div>

        <!-- Groups List -->
        @if ($groups->count())
            <ul class="divide-y divide-pink-100 rounded-lg border border-pink-100 overflow-hidden shadow-lg">
                @foreach($groups as $group)
                    <li class="bg-pink-50 hover:bg-pink-100 dark:bg-pink-900 dark:hover:bg-pink-800 transition">
                        <a href="{{ route('groupchats.show', $group) }}" class="block px-4 py-3 flex justify-between items-center">
                            <div>
                                <span class="font-semibold text-pink-800 dark:text-pink-200">{{ $group->name }}</span>
                            </div>
                            <div class="text-pink-600 dark:text-pink-300 text-sm">
                                {{ $group->members->count() }} member{{ $group->members->count() > 1 ? 's' : '' }}
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
        @else
            <div class="text-center text-pink-500 dark:text-pink-300 py-12">
                <p class="mb-2">You have no groups yet.</p>
                <a href="{{ route('groupchats.create') }}" class="hover:underline font-medium">
                    Create one now
                </a>
            </div>
        @endif
    </div>
</x-app-layout>



