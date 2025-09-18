<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Log In') }} - Login</title>

     @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Additional CSS for login/auth page -->
    @vite('resources/css/auth.css')
</head>
<body class="flex items-center justify-center min-h-screen bg-gradient-to-br from-teal-50 via-cyan-100 to-sky-100">

    <div class="w-full max-w-md p-8 auth-card">
        <h1 class="text-3xl font-extrabold mb-6 text-center text-cyan-800">Welcome Back</h1>

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input id="email" type="email" name="email" required autofocus
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition duration-300 bg-white/70 backdrop-blur-sm">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input id="password" type="password" name="password" required
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition duration-300 bg-white/70 backdrop-blur-sm">
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input id="remember" type="checkbox" name="remember"
                        class="h-4 w-4 text-cyan-600 focus:ring-cyan-500 border-gray-300 rounded">
                    <label for="remember" class="ml-2 block text-sm text-gray-900">
                        Remember Me
                    </label>
                </div>

                @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-cyan-600 hover:text-indigo-600 hover:underline transition text-sm">
                    Forgot Your Password?
                </a>
                @endif
            </div>

            <div>
                <button type="submit"
                    class="w-full py-3 px-4 rounded-lg shadow-md text-white bg-cyan-600 hover:bg-cyan-700 transition duration-300 font-semibold">
                    Login
                </button>
            </div>
        </form>

        <p class="mt-6 text-center text-gray-500 text-sm">
            Don't have an account? 
            <a href="{{ route('register') }}" class="text-pink-500 hover:text-pink-600 font-medium">Sign up</a>
        </p>
    </div>

</body>
</html>
