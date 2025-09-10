<nav x-data="{ open: false }"
     class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700"
     x-init="
        Alpine.magic('current', () => (expected) => {
            let path = window.location.pathname.replace(/^\/|\/$/g, '');
            let exp = expected.replace(/^\/|\/$/g, '');
            return path === exp;
        })
">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <img src="{{ asset('logo.jpg') }}" alt="StudyBuddyy" class="block h-12 w-10" />
                    </a>
                </div>
                <!-- Desktop Navigation Buttons: Now smaller and pastel! -->
                <div class="hidden space-x-3 sm:-my-px sm:ml-8 sm:flex" role="menubar" aria-label="Primary navigation">
                    <a href="{{ route('dashboard') }}" 
                       :class="$current('dashboard') ? 'btn-pastel-yellow active' : 'btn-pastel-yellow'"
                       class="inline-flex items-center px-2.5 py-1 rounded-md text-sm font-medium focus:outline-none transition"
                       role="menuitem" tabindex="0">
                        Dashboard
                    </a>
                    <a href="{{ route('matches.index') }}" 
                       :class="$current('matches') ? 'btn-pastel-yellow active' : 'btn-pastel-yellow'"
                       class="inline-flex items-center px-2.5 py-1 rounded-md text-sm font-medium focus:outline-none transition"
                       role="menuitem" tabindex="0">
                        Study Buddies
                    </a>
                    <a href="{{ route('groupchats.index') }}" 
                       :class="$current('groupchats') ? 'btn-pastel-yellow active' : 'btn-pastel-yellow'"
                       class="inline-flex items-center px-2.5 py-1 rounded-md text-sm font-medium focus:outline-none transition"
                       role="menuitem" tabindex="0">
                        Group Chats
                    </a>
                    <a href="{{ route('profile.edit') }}" 
                       :class="$current('profile') ? 'btn-pastel-yellow active' : 'btn-pastel-yellow'"
                       class="inline-flex items-center px-2.5 py-1 rounded-md text-sm font-medium focus:outline-none transition"
                       role="menuitem" tabindex="0">
                        Profile
                    </a>
                    <a href="{{ route('tutors.index') }}" 
                       :class="$current('tutors') ? 'btn-pastel-yellow active' : 'btn-pastel-yellow'"
                       class="inline-flex items-center px-2.5 py-1 rounded-md text-sm font-medium focus:outline-none transition"
                       role="menuitem" tabindex="0">
                        Tutors
                    </a>
                    <!-- The Reviews tab links to course review dashboard (no course param needed!) -->
                    <a href="{{ route('course_reviews.index') }}" 
                       :class="$current('course-reviews') ? 'btn-pastel-yellow active' : 'btn-pastel-yellow'"
                       class="inline-flex items-center px-2.5 py-1 rounded-md text-sm font-medium focus:outline-none transition"
                       role="menuitem" tabindex="0">
                        Reviews
                    </a>
                </div>
            </div>
            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ml-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button 
                            class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition ease-in-out duration-150" 
                            aria-haspopup="true">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ml-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1  0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">Profile</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                Log Out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
            <div class="-mr-2 flex items-center sm:hidden">
                <!-- Hamburger (can be implemented if needed) -->
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden" id="mobile-menu">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">Dashboard</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('matches.index')" :active="request()->routeIs('matches.index')">Study Buddies</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('groupchats.index')" :active="request()->routeIs('groupchats.index')">Group Chats</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.edit')">Profile</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('tutors.index')" :active="request()->routeIs('tutors.index')">Tutors</x-responsive-nav-link>
            <!-- Reviews tab in mobile menu -->
            <x-responsive-nav-link :href="route('course_reviews.index')" :active="request()->is('course-reviews')">Reviews</x-responsive-nav-link>
        </div>
        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200 dark:border-gray-600">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800 dark:text-gray-200">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>
            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">Profile</x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">Log Out</x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>

    <style>
        .btn-pastel-yellow {
            background-color: #fceec8;
            color: #b2861a;
            border-radius: 10px;
            padding: 0.28rem 0.8rem;
            font-weight: 600;
            font-size: 0.95rem;
            box-shadow: 0 2px 4px rgba(185, 151, 0, 0.14);
            transition: background-color 0.3s, color 0.3s, transform 0.2s;
            user-select: none;
            text-decoration: none;
            text-align: center;
            line-height: 1.1;
        }
        .btn-pastel-yellow:hover {
            background-color: #f9d879;
            color: #6d5300;
            transform: translateY(-1px);
            box-shadow: 0 3px 7px rgba(185, 151, 0, 0.18);
        }
        .btn-pastel-yellow.active {
            box-shadow: 0 3px 10px rgba(185, 151, 0, 0.21);
        }
    </style>
</nav>





