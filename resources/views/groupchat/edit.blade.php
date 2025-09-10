<x-app-layout>
    <x-slot name="header">
        <h2>{{ __('Edit Group') }}</h2>
    </x-slot>

    <form method="POST" action="{{ route('groupchats.update', $groupchat->id) }}" 
          class="max-w-lg mx-auto mt-6 bg-white dark:bg-gray-800 p-6 rounded shadow">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="name" class="block font-medium text-gray-700">Group Name</label>
            <input id="name" name="name" type="text" value="{{ $groupchat->name }}" required maxlength="255"
                   class="w-full mt-2 border-gray-300 rounded focus:ring-indigo-500 
                          focus:border-indigo-500 dark:bg-gray-900 dark:text-gray-100" />
        </div>

        <div class="mb-4">
            <label class="block font-medium text-gray-700">Update Members</label>
            <select name="member_ids[]" multiple size="5"
                    class="w-full mt-2 border-gray-300 rounded focus:ring-indigo-500 
                           focus:border-indigo-500 dark:bg-gray-900 dark:text-gray-100">
                @foreach($users as $user)
                    <option value="{{ $user->id }}" 
                        {{ $groupchat->members->contains($user->id) ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
            <small class="text-gray-400">Hold Ctrl (Windows) or Command (Mac) to select multiple.</small>
        </div>

        <button type="submit"
                class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-2 rounded">
            Update Group
        </button>
    </form>
</x-app-layout>
