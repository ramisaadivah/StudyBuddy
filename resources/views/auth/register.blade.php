<x-guest-layout>
    <style>
        /* Full-page background with image */
        body, html {
            height: 100%;
            margin: 0;
        }
        body {
            background-image: url('{{ asset('background.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            min-height: 100vh;
        }
        /* White transparent overlay for readability */
        .auth-bg-overlay {
            background-color: rgba(255, 255, 255, 0.85);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        /* Pastel card */
        .auth-form-card {
            background: #fff6de;
            border-radius: 18px;
            padding: 2rem 2.25rem;
            box-shadow: 0 0 24px rgba(0,0,0,0.07);
            max-width: 400px;
            width: 100%;
        }
    </style>

    <div class="auth-bg-overlay">
        <div class="auth-form-card">

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name -->
                <div>
                    <x-input-label for="name" :value="__('Name')" />
                    <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="institution" :value="__('Institution')" />
                    <x-text-input id="institution" name="institution" type="text" class="block mt-1 w-full"
                                  :value="old('institution')" required />
                    <x-input-error :messages="$errors->get('institution')" class="mt-2" />
                </div>
                
                <!-- Email Address -->
                <div class="mt-4">
                    <x-input-label for="email" :value="__('Email')" />
                    <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div class="mt-4">
                    <x-input-label for="password" :value="__('Password')" />
                    <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Confirm Password -->
                <div class="mt-4">
                    <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                    <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <!-- Courses Input -->
                <div class="mt-4">
                    <x-input-label for="course_codes" :value="__('Enter Course Codes (comma separated)')" />
                    <input id="course_codes" name="course_codes" type="text" value="{{ old('course_codes') }}"
                        class="block mt-1 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                        placeholder="e.g. CSE101, MAT102" required />
                    <x-input-error :messages="$errors->get('course_codes')" class="mt-2" />
                </div>

                <!-- Register Button and Login link -->
                <div class="flex items-center justify-end mt-4">
                    <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('login') }}">
                        {{ __('Already registered?') }}
                    </a>

                    <x-primary-button class="ml-4">
                        {{ __('Register') }}
                    </x-primary-button>
                </div>

            </form>
        </div>
    </div>
</x-guest-layout>

