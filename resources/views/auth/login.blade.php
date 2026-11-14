
<x-guest-layout>

    <div class="w-full max-w-md mx-auto">

        <!-- Login Header -->
        <div class="text-center mb-8">
            <div class="mx-auto flex items-center justify-center w-16 h-16 rounded-2xl bg-indigo-600 shadow-lg shadow-indigo-200 mb-5">

    <svg xmlns="http://www.w3.org/2000/svg"
        class="w-8 h-8 text-white"
        fill="none"
        viewBox="0 0 24 24"
        stroke="currentColor"
        stroke-width="1.8">

        <path stroke-linecap="round" stroke-linejoin="round"
            d="M22 10L12 5 2 10l10 5 10-5z" />

        <path stroke-linecap="round" stroke-linejoin="round"
            d="M6 12v5c3.5 2.5 8.5 2.5 12 0v-5" />

        <path stroke-linecap="round" stroke-linejoin="round"
            d="M22 10v6" />

    </svg>

</div>

            <h2 class="text-3xl font-bold tracking-tight text-gray-900">
                Welcome Back
            </h2>

            <p class="mt-2 text-sm text-gray-500">
                Sign in to access your student management system.
            </p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <!-- Login Form -->
        <form method="POST" action="{{ route('login') }}"
            class="bg-white p-8 rounded-2xl shadow-xl shadow-gray-200/60 border border-gray-100">

            @csrf

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Email Address')"
                    class="text-sm font-semibold text-gray-700" />

                <x-text-input
                    id="email"
                    class="block mt-2 w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-indigo-500 focus:bg-white focus:ring-indigo-500 transition"
                    type="email"
                    name="email"
                    :value="old('email')"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="Enter your email address" />

                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mt-5">
                <x-input-label for="password" :value="__('Password')"
                    class="text-sm font-semibold text-gray-700" />

                <x-text-input
                    id="password"
                    class="block mt-2 w-full rounded-xl border-gray-300 bg-gray-50 px-4 py-3 text-sm focus:border-indigo-500 focus:bg-white focus:ring-indigo-500 transition"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Enter your password" />

                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember Me & Forgot Password -->
            <div class="flex items-center justify-between mt-5">

                <label for="remember_me" class="inline-flex items-center cursor-pointer">
                    <input
                        id="remember_me"
                        type="checkbox"
                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                        name="remember">

                    <span class="ms-2 text-sm text-gray-600">
                        {{ __('Remember me') }}
                    </span>
                </label>

                @if (Route::has('password.request'))
                    <a class="text-sm font-medium text-indigo-600 hover:text-indigo-800 transition"
                        href="{{ route('password.request') }}">
                        {{ __('Forgot password?') }}
                    </a>
                @endif

            </div>

            <!-- Login Button -->
            <div class="mt-7">
                <x-primary-button class="w-full justify-center py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-800 text-sm font-semibold tracking-wide shadow-lg shadow-indigo-200 transition duration-200">
                    {{ __('Sign In') }}
                </x-primary-button>
            </div>

            <!-- Footer -->
            <div class="mt-7 pt-5 border-t border-gray-100 text-center">
                <p class="text-xs text-gray-400">
                    Student Information Management System
                </p>
            </div>

        </form>

        <p class="mt-6 text-center text-xs text-gray-400">
            &copy; {{ date('Y') }} Student Management System. All rights reserved.
        </p>

    </div>

</x-guest-layout>
