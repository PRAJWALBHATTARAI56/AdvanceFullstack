<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex max-w-6xl flex-col gap-3 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <a href="{{ url('/') }}" class="text-lg font-semibold tracking-tight text-white hover:text-blue-200">
            Training Institute
        </a>
        <div class="flex flex-col gap-2 md:flex-row md:items-center md:gap-2">
            @auth
                <a href="{{ route('courses.index') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-800 {{ request()->routeIs('courses.*') ? 'bg-gray-800 text-white' : 'text-gray-200' }}">
                    Courses
                </a>
                <a href="{{ route('students.index') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-800 {{ request()->routeIs('students.*') ? 'bg-gray-800 text-white' : 'text-gray-200' }}">
                    Students
                </a>
                <span class="px-3 py-2 text-sm text-gray-300">{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" class="inline-form">
                    @csrf
                    <button type="submit" class="w-full rounded-md px-3 py-2 text-left text-sm font-medium text-gray-200 hover:bg-gray-800 md:w-auto">
                        Log out
                    </button>
                </form>
            @endauth

            @guest
                <a href="{{ route('login') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-800 {{ request()->routeIs('login') ? 'bg-gray-800 text-white' : 'text-gray-200' }}">
                    Login
                </a>
                <a href="{{ route('register') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-800 {{ request()->routeIs('register') ? 'bg-gray-800 text-white' : 'text-gray-200' }}">
                    Register
                </a>
            @endguest
        </div>
    </div>
</nav>
