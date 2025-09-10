<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-yellow-700 dark:text-yellow-400 leading-tight text-center">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-8 bg-yellow-50 dark:bg-yellow-900 min-h-screen flex flex-col md:flex-row md:items-start md:justify-center gap-8">

        <!-- Main Dashboard Section -->
        <div class="flex-1 flex flex-col items-center">

            <!-- Greeting card -->
            <div class="p-6 bg-yellow-100 dark:bg-yellow-700 rounded-lg shadow-md border border-yellow-300 dark:border-yellow-600 text-yellow-900 dark:text-yellow-100 w-full max-w-3xl mb-6">
                <h3 class="text-xl font-semibold mb-4">Hello, {{ auth()->user()->name }}!</h3>
                <p>Welcome back. Here’s your study calendar and task list for the month.</p>
            </div>

            <!-- study calendar -->
            <div class="p-6 bg-yellow-100 dark:bg-yellow-700 rounded-lg shadow-md border border-yellow-300 dark:border-yellow-600 text-yellow-900 dark:text-yellow-100 w-full max-w-2xl">
                <h3 class="text-xl font-semibold mb-4">Study Calendar - {{ now()->format('F Y') }}</h3>
                <form method="POST" action="{{ route('dashboard.saveTasks') }}">
                    @csrf

                    <div class="grid grid-cols-7 gap-3 text-center text-sm">
                        @foreach(['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $day)
                            <div class="font-semibold">{{ $day }}</div>
                        @endforeach

                        @php
                            $startOfMonth = now()->startOfMonth();
                            $totalDays = now()->daysInMonth;
                            $startDayOfWeek = $startOfMonth->dayOfWeek;
                        @endphp

                        @for ($i = 0; $i < $startDayOfWeek; $i++)
                            <div></div>
                        @endfor

                        @for ($day = 1; $day <= $totalDays; $day++)
                            @php
                                $dateKey = now()->format('Y-m-') . str_pad($day, 2, '0', STR_PAD_LEFT);
                                $savedTasks = session('tasks.' . $dateKey, '');
                            @endphp
                            <div class="border border-yellow-400 dark:border-yellow-600 rounded p-1 flex flex-col">
                                <div class="font-semibold text-xs mb-1">{{ $day }}</div>
                                <textarea 
                                    name="tasks[{{ $dateKey }}]" 
                                    rows="2" 
                                    class="resize-none rounded border border-yellow-300 dark:border-yellow-500 bg-yellow-50 dark:bg-yellow-800 text-yellow-900 dark:text-yellow-100 text-xs p-1 focus:outline-none focus:ring-1 focus:ring-yellow-400 dark:focus:ring-yellow-600"
                                    placeholder="Add task...">{{ $savedTasks }}</textarea>
                            </div>
                        @endfor
                    </div>

                    <div class="mt-4 text-center">
                        <button type="submit" class="bg-yellow-400 hover:bg-yellow-500 text-white px-6 py-2 rounded-md shadow-md transition">
                            Save Tasks
                        </button>
                    </div>
                </form>
            </div>

            <!-- Pastel Notifications Widget -->
            <div class="mt-8 w-full max-w-lg">
                <div class="bg-pastel-yellow-light rounded-lg p-5 shadow-md">
                    <h4 class="text-pastel-purple font-bold mb-3 flex items-center text-lg">
                        <svg class="w-5 h-5 mr-2 text-pastel-orange" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405C18.065 15.026 18 14.552 18 14V12a6 6 0 10-12 0v2c0 .552-.065 1.026-.195 1.595L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        Notifications
                    </h4>
                    @forelse($notifications as $note)
                        <div class="mb-3 px-3 py-2 rounded bg-white shadow text-sm {{ $note->read ? 'opacity-60' : '' }}">
                            <div class="font-semibold text-pastel-orange">{{ $note->title }}</div>
                            <div class="text-pastel-purple-light">{{ $note->body }}</div>
                            <div class="text-xs text-gray-400 text-right">{{ $note->created_at->diffForHumans() }}</div>
                        </div>
                    @empty
                        <div class="text-center text-pastel-purple-light italic py-2">No recent notifications.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Game Sidebar -->
        <div class="flex-shrink-0 w-full md:w-[330px] mt-10 md:mt-0">
            @php
                $emojis = ['🍓', '🍓', '🌻', '🌻', '🐶', '🐶'];
                shuffle($emojis);
            @endphp
            <div id="emoji-memory-game" class="bg-pastel-yellow-light rounded-xl shadow p-6 w-full mx-auto">
                <h3 class="text-xl font-bold text-pastel-purple mb-3">🧠 Emoji Memory Flip</h3>
                <div class="grid grid-cols-3 gap-4">
                    @foreach($emojis as $idx => $emoji)
                        <button type="button"
                            class="emoji-card bg-white border border-yellow-200 rounded-lg h-16 text-2xl select-none cursor-pointer"
                            data-idx="{{ $idx }}" data-emoji="{{ $emoji }}"
                            onclick="flipEmojiCard(this)">
                            <span class="emoji" style="opacity:0;">{{ $emoji }}</span>
                        </button>
                    @endforeach
                </div>
                <div id="emoji-memory-status" class="text-center mt-4 text-lg text-pastel-purple"></div>
            </div>
        </div>
    </div>

    <style>
        .btn-pastel-yellow {
            display: flex;
            justify-content: center;
            align-items: center;
            background: #fceec8;
            color: #b2861a;
            font-weight: 600;
            padding: 1rem 1.5rem;
            border-radius: 10px;
            box-shadow: 0 3px 6px rgba(185, 151, 0, 0.3);
            text-decoration: none;
            font-size: 1.125rem;
            user-select: none;
            transition: background 0.3s ease, color 0.3s ease, transform 0.2s ease;
        }
        .btn-pastel-yellow:hover {
            background: #f9d879;
            color: #6d5300;
            transform: translateY(-2px);
            box-shadow: 0 5px 10px rgba(185, 151, 0, 0.4);
        }
        .btn-pastel-yellow:active {
            transform: translateY(-1px);
            box-shadow: 0 2px 5px rgba(185, 151, 0, 0.2);
        }
        .bg-pastel-yellow-light { background-color: #FFF5BA; }
        .text-pastel-purple { color: #6B5B95; }
        .text-pastel-purple-light { color: #A398D1; }
        .text-pastel-orange { color: #F4A261; }
        .emoji-card.matched { box-shadow: 0 0 8px #ffe066; }
        .emoji-card .emoji { transition: opacity 0.25s; }
    </style>

    <script>
        let flipped = [];
        let matched = [];
        let attempts = 0;
        function flipEmojiCard(btn) {
            if (flipped.length < 2 && !btn.classList.contains('matched') && !flipped.includes(btn)) {
                btn.querySelector('.emoji').style.opacity = 1;
                flipped.push(btn);
                if (flipped.length === 2) {
                    attempts++;
                    setTimeout(() => {
                        let emoji1 = flipped[0].getAttribute('data-emoji');
                        let emoji2 = flipped[1].getAttribute('data-emoji');
                        if (emoji1 === emoji2) {
                            flipped[0].classList.add('matched','bg-yellow-200');
                            flipped[1].classList.add('matched','bg-yellow-200');
                            matched.push(emoji1);
                        } else {
                            flipped[0].querySelector('.emoji').style.opacity = 0;
                            flipped[1].querySelector('.emoji').style.opacity = 0;
                        }
                        flipped = [];
                        let allMatched = document.querySelectorAll('.matched').length;
                        if (allMatched === 6) {
                            document.getElementById('emoji-memory-status').innerHTML =
                                '🎉 You matched all pairs in <span class="font-bold">' + attempts + '</span> attempts!';
                        }
                    }, 700);
                }
            }
        }
    </script>
</x-app-layout>



