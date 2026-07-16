<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }} - Create Account</title>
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
                Showcase Your Fashion Legacy.
            </h1>

            <!-- Description -->
            <p class="text-lg text-black text-center mb-8 max-w-md">
                Sign up to represent your college, manage details, and highlight the programs that shape the future of fashion.
            </p>

            <!-- Image -->
            <div class="w-full max-w-md">
                <img src="/images/Create.png" alt="Fashion Show" class="w-full h-64 object-cover rounded-lg border border-gray-300">
            </div>
        </div>

        <!-- Right Panel - Create Account Form -->
        <div class="w-full lg:w-1/2 bg-white flex flex-col justify-center px-8 lg:px-16">
            <div class="max-w-md mx-auto w-full">
                <!-- Welcome Message -->
                <div class="text-center mb-6">
                    <h2 class="text-3xl font-bold text-[#E91E63] mb-2">Create Account</h2>
                    
                </div>

                <!-- Session Status -->
                @if (session('status'))
                    <div class="mb-4 text-sm text-green-600 bg-green-50 p-3 rounded">
                        {{ session('status') }}
                    </div>
                @endif

                <!-- Create Account Form -->
                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <!-- Organization Name Field -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Organization Name</label>
                        <input type="text" 
                               name="name" 
                               value="{{ old('name') }}" 
                               required 
                               autofocus 
                               autocomplete="organization" 
                               placeholder="Enter your organization name"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#E91E63] focus:border-transparent outline-none transition-all" />
                        @error('name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email Field -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input type="email" 
                               name="email" 
                               value="{{ old('email') }}" 
                               required 
                               autocomplete="username" 
                               placeholder="Enter your email"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#E91E63] focus:border-transparent outline-none transition-all" />
                        @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Phone Number Field -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                        <input type="tel" 
                               name="phone" 
                               value="{{ old('phone') }}" 
                               autocomplete="tel" 
                               placeholder="Enter your phone number"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#E91E63] focus:border-transparent outline-none transition-all" />
                        @error('phone')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Institution Type Selection -->
                    <div>
                        <span class="block text-sm font-medium text-gray-700 mb-2">Registering as</span>
                        <div class="flex gap-4">
                            <label class="flex items-center gap-2 text-sm text-gray-700">
                                <input type="radio" name="institution_type" value="institution" class="text-[#E91E63] focus:ring-[#E91E63]" {{ old('institution_type', 'institution') === 'institution' ? 'checked' : '' }}>
                                Institution
                            </label>
                            <label class="flex items-center gap-2 text-sm text-gray-700">
                                <input type="radio" name="institution_type" value="college" class="text-[#E91E63] focus:ring-[#E91E63]" {{ old('institution_type') === 'college' ? 'checked' : '' }}>
                                College
                            </label>
                        </div>
                        @error('institution_type')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password Field -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                        <input type="password" 
                               name="password" 
                               required 
                               autocomplete="new-password" 
                               placeholder="Create a password"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#E91E63] focus:border-transparent outline-none transition-all" />
                        @error('password')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Confirm Password Field -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Confirm password</label>
                        <input type="password" 
                               name="password_confirmation" 
                               required 
                               autocomplete="new-password" 
                               placeholder="Confirm your password"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#E91E63] focus:border-transparent outline-none transition-all" />
                        @error('password_confirmation')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Create Account Button -->
                    <button type="submit" 
                            class="w-full bg-[#E91E63] text-white py-2 px-4 rounded-lg font-semibold hover:bg-[#d81b60] transition-colors focus:ring-2 focus:ring-[#E91E63] focus:ring-offset-2">
                        Create Account
                    </button>

                    <!-- Sign In Link -->
                    <p class="text-center text-sm text-gray-600">
                        Already have an account? 
                        <a href="{{ route('login') }}" class="text-green-600 hover:underline font-medium">Sign in</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</body>
</html>