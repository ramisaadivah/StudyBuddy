<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-yellow-900 dark:text-yellow-500 leading-tight">
            {{ __('Your StudyBuddies') }}
        </h2>
    </x-slot>

    @php
        $pastelBackgrounds = [
            'bg-pink-100 dark:bg-pink-700 text-pink-900 dark:text-pink-200',
            'bg-green-100 dark:bg-green-700 text-green-900 dark:text-green-200',
            'bg-blue-100 dark:bg-blue-700 text-blue-900 dark:text-blue-200',
            'bg-yellow-100 dark:bg-yellow-700 text-yellow-900 dark:text-yellow-200',
            'bg-purple-100 dark:bg-purple-700 text-purple-900 dark:text-purple-200',
            'bg-teal-100 dark:bg-teal-700 text-teal-900 dark:text-teal-200',
            'bg-indigo-100 dark:bg-indigo-700 text-indigo-900 dark:text-indigo-200',
        ];
    @endphp

    <div class="min-h-screen bg-gradient-to-r from-pink-50 via-yellow-50 to-blue-50 dark:from-pink-900 dark:via-yellow-900 dark:to-blue-900 p-8">
        <div class="max-w-4xl mx-auto space-y-6 rounded-lg shadow-lg border border-yellow-200 dark:border-yellow-700 p-6 bg-white dark:bg-gray-900 bg-opacity-80 dark:bg-opacity-80">

            @if($matchedUsers->isEmpty())
                <p class="text-gray-700 dark:text-gray-300 text-center text-lg">
                    No users found sharing your courses.
                </p>
            @else
                <ul class="flex flex-wrap gap-4 justify-center">
                    @foreach($matchedUsers as $index => $matched)
                        @php
                            $colorClass = $pastelBackgrounds[$index % count($pastelBackgrounds)];
                        @endphp
                        <li class="w-48 h-50 p-4 rounded-md shadow border border-gray-200 dark:border-yellow-600 text-center text-sm flex flex-col justify-between {{ $colorClass }}">
                            <div>
                                <h3 class="font-semibold text-lg mb-1 truncate" title="{{ $matched->name }}">{{ $matched->name }}</h3>
                                <p class="mb-3 truncate" title="{{ $matched->email }}">{{ $matched->email }}</p>
                            </div>
                            <a href="{{ route('chat.start', ['user' => $matched->id]) }}"
                               class="inline-block px-4 py-1 bg-white dark:bg-yellow-300 text-gray-700 dark:text-gray-900 font-semibold rounded-md shadow hover:bg-gray-100 dark:hover:bg-yellow-400 transition text-sm">
                                Start Chat
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif

        </div>
    </div>
</x-app-layout>
