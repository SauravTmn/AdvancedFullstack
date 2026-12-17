<nav class="bg-gray-900 text-white">
    <div class="flex flex-col gap-3 px-4 py-4 md:flex-row md:items-center md:justify-between md:px-6">
        <a href="{{ route('students.index') }}" class="text-lg font-bold text-white hover:text-gray-300">Training Institute</a>

        <div class="flex flex-wrap items-center gap-2 md:gap-4">
            @auth
                <a href="{{ route('students.index') }}" class="rounded px-3 py-2 text-sm {{ request()->routeIs('students.*') ? 'bg-gray-700 font-medium text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}">Students</a>
                <a href="{{ route('courses.index') }}" class="rounded px-3 py-2 text-sm {{ request()->routeIs('courses.*') ? 'bg-gray-700 font-medium text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}">Courses</a>

                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="cursor-pointer rounded px-3 py-2 text-sm text-gray-200 hover:bg-gray-800 hover:text-white">Log Out</button>
                </form>
            @endauth

            @guest
                <a href="{{ route('register') }}" class="rounded px-3 py-2 text-sm {{ request()->routeIs('register') ? 'bg-gray-700 font-medium text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}">Register</a>
                <a href="{{ route('login') }}" class="rounded px-3 py-2 text-sm {{ request()->routeIs('login') ? 'bg-gray-700 font-medium text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}">Login</a>
            @endguest
        </div>
    </div>
</nav>
