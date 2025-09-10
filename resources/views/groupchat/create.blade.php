<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-900 dark:text-gray-200 leading-tight">
            {{ __('Create Group') }}
        </h2>
    </x-slot>

    <div class="max-w-lg mx-auto mt-6 bg-white dark:bg-gray-800 p-6 rounded shadow">
        <form method="POST" action="{{ route('groupchats.store') }}">
            @csrf

            <!-- Group Name -->
            <div class="mb-4">
                <label for="name" class="block font-medium text-gray-700 dark:text-gray-200">Group Name</label>
                <input id="name" name="name" type="text" required maxlength="255"
                       class="w-full mt-2 border-gray-300 rounded focus:ring-indigo-500 
                              focus:border-indigo-500 dark:bg-gray-900 dark:text-gray-100" />
            </div>

            <!-- Members Selection -->
            <div class="mb-4">
                <label class="block font-medium text-gray-700 dark:text-gray-200">Add Members</label>
                <select name="member_ids[]" multiple required size="5"
                        class="w-full mt-2 border-gray-300 rounded focus:ring-indigo-500 
                               focus:border-indigo-500 dark:bg-gray-900 dark:text-gray-100">
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
                <small class="text-gray-400 block mt-1">
                    Hold Ctrl (Windows) or Command (Mac) to select multiple members.
                </small>
            </div>

            <!-- Submit Button -->
            <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-2 rounded shadow">
                Create Group
            </button>
        </form>
    </div>
</x-app-layout>


