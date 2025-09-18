<header class="bg-white shadow-md">
    <div class="container mx-auto flex justify-between items-center py-4 px-6">
        <!-- Logo / Site Name -->
        <a href="{{ route('dashboard') }}" class="text-2xl font-bold text-cyan-800">{{ config('app.name') }}</a>

        <!-- Navigation / Links -->
        <nav class="space-x-6 hidden md:flex">
            <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-cyan-600 transition">Dashboard</a>
            <a href="{{ route('projects.index') }}" class="text-gray-700 hover:text-cyan-600 transition">Projects</a>
            <a href="{{ route('tasks.index') }}" class="text-gray-700 hover:text-cyan-600 transition">Tasks</a>
            <a href="{{ route('users.index') }}" class="text-gray-700 hover:text-cyan-600 transition">Users</a>
        </nav>

        <!-- User Info -->
        <div class="flex items-center space-x-4">
            <span class="text-gray-600">Hello, {{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="text-red-500 hover:text-red-700 transition">Logout</button>
            </form>
        </div>

        <!-- Mobile Menu Button (optional) -->
        <button class="md:hidden text-gray-700 focus:outline-none" id="mobile-menu-button">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
    </div>
</header>
