<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }} - Verify Email</title>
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
            <h1 class="text-4xl font-bold text-black mb-8 text-center">
                Verify Your Email
            </h1>

            <!-- Image -->
            <div class="w-full max-w-md">
                <img src="/images/Create.png" alt="Fashion Show" class="w-full h-64 object-cover rounded-lg border border-gray-300">
            </div>
        </div>

        <!-- Right Panel -->
        <div class="flex w-full lg:w-1/2 items-center justify-center bg-white">
            <div class="max-w-lg w-full p-10">
                <div class="text-center mb-8 lg:hidden">
                    <img src="/images/logo.png" alt="Logo" class="h-10 mx-auto mb-4">
                    <h2 class="text-3xl font-bold text-[#E91E63]">Verify Your Email</h2>
                    <p class="text-gray-600 mt-2">We've sent a code to <span class="font-semibold">{{ $email }}</span>.</p>
                </div>

                @if (session('status'))
                    <div class="mb-6 text-sm text-green-600 bg-green-50 border border-green-100 p-3 rounded">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('register.verify.store') }}" class="space-y-6">
                    @csrf

                    <div>
                        <label for="otp" class="block text-lg font-semibold text-gray-800 mb-2 text-center">Verification Code</label>
                        <input
                            id="otp"
                            type="text"
                            name="otp"
                            inputmode="numeric"
                            autocomplete="one-time-code"
                            value="{{ old('otp') }}"
                            class="block mx-auto w-48 px-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#E91E63] focus:border-transparent outline-none transition-all tracking-[0.5em] text-center text-2xl uppercase"
                            required
                            maxlength="4"
                        >
                        @error('otp')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between text-sm text-gray-600">
                        <span>Didn't receive the code? <a href="{{ route('register') }}" class="text-[#E91E63] font-semibold">Resend</a></span>
                        <a href="{{ route('register') }}" class="text-[#E91E63]">Start over</a>
                    </div>

                    <button type="submit" class="w-full py-3 bg-[#E91E63] text-white rounded-xl font-semibold hover:bg-[#c2174e] transition">
                        Verify and Create Account
                    </button>
                </form>

                <p class="mt-6 text-center text-sm text-gray-500">
                    Having trouble? <a href="mailto:support@fashion.com" class="text-[#E91E63] font-semibold">Contact support</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>

