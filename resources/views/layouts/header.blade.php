<header class="w-full py-3 flex justify-between items-center border-b border-gray-300 dark:border-gray-700">
    <!-- Navigation -->
    <nav class="flex gap-8 text-lg font-semibold">
        <a href="{{ route('home') }}" class="hover:text-indigo-600 transition">Home</a>
        <a href="{{ route('projects') }}" class="hover:text-indigo-600 transition">Search</a>
        <a href="{{ route('projects') }}" class="hover:text-indigo-600 transition">Explore</a>
    </nav>

    <!-- User & Mode Toggle -->
    <div class="flex items-center gap-6">
        @auth
        <span class="font-semibold">{{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="hover:text-red-600 transition">Logout</button>
        </form>
        @else
        <a href="{{ route('login') }}" class="font-bold hover:text-indigo-600 transition">Login</a>
        <a href="{{ route('register') }}" class="hover:text-gray-600 transition">Register</a>
        @endauth
        <button onclick="document.documentElement.classList.toggle('dark')"
            class="px-4 py-2 rounded-xl bg-gray-200 dark:bg-gray-700">
            Mode
        </button>
    </div>
</header>