<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-yellow-600 dark:text-yellow-400 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-yellow-50 dark:bg-yellow-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Update Profile Information Form -->
            <div class="p-6 bg-yellow-100 dark:bg-yellow-700 rounded-lg shadow-md border border-yellow-300 dark:border-yellow-600">
                <div class="max-w-xl">
                    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label for="name" class="block font-medium text-yellow-800 dark:text-yellow-300 text-sm mb-1">{{ __('Name') }}</label>
                            <input id="name" name="name" type="text"
                                   class="mt-1 block w-full rounded-md border border-yellow-400 dark:border-yellow-600 bg-yellow-50 dark:bg-yellow-800 text-yellow-900 dark:text-yellow-100 shadow-sm focus:outline-none focus:ring-2 focus:ring-yellow-400 dark:focus:ring-yellow-600"
                                   value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" />
                            @error('name')
                                <p class="text-yellow-700 dark:text-yellow-300 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="bio" class="block font-medium text-yellow-800 dark:text-yellow-300 text-sm mb-1">{{ __('Bio') }}</label>
                            <textarea id="bio" name="bio" rows="3"
                                      class="mt-1 block w-full rounded-md border border-yellow-400 dark:border-yellow-600 bg-yellow-50 dark:bg-yellow-800 text-yellow-900 dark:text-yellow-100 shadow-sm focus:outline-none focus:ring-2 focus:ring-yellow-400 dark:focus:ring-yellow-600">{{ old('bio', $user->bio) }}</textarea>
                            @error('bio')
                                <p class="text-yellow-700 dark:text-yellow-300 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="profile_photo" class="block font-medium text-yellow-800 dark:text-yellow-300 text-sm mb-1">{{ __('Profile Photo') }}</label>
                            <input id="profile_photo" name="profile_photo" type="file" accept="image/*"
                                   class="mt-1 block w-full text-yellow-700 dark:text-yellow-300" />
                            @error('profile_photo')
                                <p class="text-yellow-700 dark:text-yellow-300 text-sm mt-1">{{ $message }}</p>
                            @enderror
                            @if($user->profile_photo)
                                <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="Profile Photo"
                                     class="mt-4 rounded-lg h-24 w-24 object-cover border-2 border-yellow-400 dark:border-yellow-600" />
                            @endif
                        </div>

                        <div>
                            <button type="submit" class="bg-yellow-400 hover:bg-yellow-500 text-white px-6 py-2 rounded-md shadow-md transition">
                                {{ __('Save') }}
                            </button>
                        </div>
                    </form>

                    @if(session('status') == 'profile-updated')
                        <p class="mt-4 text-green-600 dark:text-green-400 font-semibold">Profile updated successfully.</p>
                    @endif
                </div>
            </div>

            <!-- Display User's Courses -->
            <div class="p-6 bg-yellow-100 dark:bg-yellow-700 rounded-lg shadow-md border border-yellow-300 dark:border-yellow-600">
                <div class="max-w-xl">
                    <h3 class="font-semibold text-lg text-yellow-700 dark:text-yellow-200 mb-4">My Courses</h3>

                    @php
                        $courses = $user->courses ?? collect();
                    @endphp

                    @if($courses->isEmpty())
                        <p class="text-yellow-700 dark:text-yellow-300">You have not enrolled in any courses yet.</p>
                    @else
                        <ul class="list-disc list-inside text-yellow-800 dark:text-yellow-300 space-y-1">
                            @foreach($courses as $course)
                                <li>{{ $course->code }} - {{ $course->name }}</li>
                            @endforeach
                        </ul>
                    @endif

                    <a href="{{ route('profile.courses.edit') }}" class="inline-block mt-4 px-4 py-2 bg-yellow-400 hover:bg-yellow-500 text-white rounded shadow-md transition">
                        Manage My Courses
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>





