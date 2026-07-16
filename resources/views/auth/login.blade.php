<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }} - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="font-sans">
    <div class="min-h-screen flex">
        <!-- Left Panel - Informational -->
        <div class="hidden lg:flex lg:w-1/2 bg-gray-100 flex-col justify-center items-center px-12">
            <!-- Logo -->
            <div class="text-center mb-8">
                <img src="/images/logo.png" alt="Logo" class="h-12 mx-auto mb-4">
            </div>

            <!-- Main Heading -->
            <h1 class="text-4xl font-bold text-black mb-6 text-center">
                Manage. Update. Inspire.
            </h1>

            <!-- Description -->
            <p class="text-lg text-black text-center mb-8 max-w-md">
                Login to update your institution's profile, programs, and connect with aspiring fashion professionals.
            </p>

            <!-- Image -->
            <div class="w-full max-w-md">
                <img src="/images/login.png" alt="Fashion Institution" class="w-full h-64 object-cover rounded-lg border border-gray-300">
            </div>
        </div>

        <!-- Right Panel - Login Form -->
        <div class="w-full lg:w-1/2 bg-white flex flex-col justify-center px-8 lg:px-16">
            <div class="max-w-md mx-auto w-full">
                <!-- Welcome Message -->
                <div class="text-center mb-8">
                    <h2 class="text-3xl font-bold text-[#E91E63] mb-2">Welcome Back</h2>
                    <p class="text-gray-600">Access Your College Portal</p>
                </div>

                <!-- Session Status -->
                @if (session('status'))
                    <div class="mb-4 text-sm text-green-600 bg-green-50 p-3 rounded">
                        {{ session('status') }}
                    </div>
                @endif

                <!-- Login Form -->
                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <!-- Email Field -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input type="email" 
                               name="email" 
                               value="{{ old('email') }}" 
                               required 
                               autofocus 
                               autocomplete="username" 
                               placeholder="Enter your Email"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#E91E63] focus:border-transparent outline-none transition-all" />
                        @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password Field -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                        <input type="password" 
                               name="password" 
                               required 
                               autocomplete="current-password" 
                               placeholder="Enter your Password"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#E91E63] focus:border-transparent outline-none transition-all" />
                        @error('password')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="flex items-center justify-between text-sm">
                        <label class="flex items-center">
                            <input type="checkbox" name="remember" class="rounded border-gray-300 text-[#E91E63] focus:ring-[#E91E63]">
                            <span class="ml-2 text-gray-600">Remember me</span>
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-[#E91E63] hover:underline">Forgot Password?</a>
                        @endif
                    </div>

                    <!-- Sign In Button -->
                    <button type="submit" 
                            class="w-full bg-[#E91E63] text-white py-3 px-4 rounded-lg font-semibold hover:bg-[#d81b60] transition-colors focus:ring-2 focus:ring-[#E91E63] focus:ring-offset-2">
                        Sign In
                    </button>

                    <!-- Sign Up Link -->
                    @if (Route::has('register'))
                        <p class="text-center text-sm text-gray-600">
                            Don't have an account? 
                            <a href="{{ route('register') }}" class="text-green-600 hover:underline font-medium">Sign up</a>
                        </p>
                    @endif
                </form>
            </div>
        </div>
    </div>
</body>
</html>
