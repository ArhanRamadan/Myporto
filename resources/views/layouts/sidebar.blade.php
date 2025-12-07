<aside class="
    fixed top-6 left-6 w-60 h-[92vh] rounded-3xl 
    bg-white/70 dark:bg-gray-900/60 backdrop-blur-xl 
    border border-gray-200 dark:border-gray-700 
    shadow-xl p-6 z-40
">
    <h2 class="text-xl font-bold mb-6">My Portfolio</h2>

    <nav class="space-y-3 text-gray-700 dark:text-gray-200">
        <a href="{{ route('home') }}" class="block px-4 py-2 rounded-xl hover:bg-emerald-100 dark:hover:bg-emerald-900">Home</a>
        <a href="{{ route('projects') }}" class="block px-4 py-2 rounded-xl hover:bg-emerald-100 dark:hover:bg-emerald-900">Projects</a>
        <a href="{{ route('about') }}" class="block px-4 py-2 rounded-xl hover:bg-emerald-100 dark:hover:bg-emerald-900">About</a>
        <a href="{{ route('contact') }}" class="block px-4 py-2 rounded-xl hover:bg-emerald-100 dark:hover:bg-emerald-900">Contact</a>
    </nav>
</aside>
