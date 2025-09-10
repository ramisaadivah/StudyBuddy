<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-blue-600 dark:text-blue-400 leading-tight">
            Manage My Courses
        </h2>
    </x-slot>

    <div class="py-12 bg-blue-50 dark:bg-blue-900 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('status') == 'courses-updated')
                <p class="mb-4 text-green-600 dark:text-green-400 font-semibold">
                    Courses updated successfully.
                </p>
            @endif

            <div class="p-6 bg-blue-100 dark:bg-blue-700 rounded-xl shadow-lg border border-blue-300 dark:border-blue-600">
                <form method="POST" action="{{ route('profile.courses.update') }}" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($courses as $course)
                            <label class="flex items-center space-x-3 p-3 bg-blue-50 dark:bg-blue-800 rounded-lg shadow-sm hover:bg-blue-200 dark:hover:bg-blue-700 transition cursor-pointer">
                                <input
                                    type="checkbox"
                                    name="courses[]"
                                    value="{{ $course->id }}"
                                    class="form-checkbox h-5 w-5 text-blue-600 dark:text-blue-400"
                                    {{ in_array($course->id, $userCourseIds) ? 'checked' : '' }}
                                />
                                <span class="text-blue-800 dark:text-blue-200 font-medium">
                                    {{ $course->code }} - {{ $course->name }}
                                </span>
                            </label>
                        @endforeach
                    </div>

                    <div class="mt-6">
                        <button type="submit"
                            class="bg-blue-400 hover:bg-blue-500 text-white font-semibold px-6 py-2 rounded-2xl shadow-lg transition transform hover:scale-105">
                            Save Courses
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>


