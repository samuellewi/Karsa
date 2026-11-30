@extends('layout.auth')

@section('title', 'Create Account | Karsa')

@section('content')
<div class="min-h-screen grid lg:grid-cols-2">
    <!-- bagian kiri -->
    <section class="relative hidden overflow-hidden bg-[#2457E7] p-12 text-white lg:flex lg:flex-col lg:justify-between">
        <div class="absolute -right-32 -top-32 h-96 w-96 rounded-full border border-white/10"></div>
        <div class="absolute -bottom-40 -left-32 h-[500px] w-[500px] rounded-full border border-white/10"></div>
        <div class="absolute right-20 top-1/2 h-72 w-72 -translate-y-1/2 rounded-full bg-blue-400/20 blur-3xl"></div>

        <a href="/" class="relative z-10 inline-flex items-center gap-2">
            <img src="{{ asset('image/removebg-logo.png') }}" alt="Karsa" class="h-10 w-auto brightness-0 invert">
        </a>

        <div class="relative z-10 mx-auto w-full max-w-lg">
            <div class="rotate-[-3deg] rounded-2xl border border-white/20 bg-white p-5 text-gray-900 shadow-2xl">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-purple-100 text-purple-600">
                        <span class="material-icon">groups</span>
                    </div>
                    <div>
                        <p class="text-sm font-semibold">Student Collaboration</p>
                        <p class="text-xs text-gray-400">Build something together</p>
                    </div>
                </div>

                <div class="mt-5">
                    <p class="text-base font-semibold">
                        Great ideas start with great connections.
                    </p>
                    <p class="mt-2 text-sm leading-6 text-gray-500">
                        Meet students, exchange perspectives, and collaborate on projects that matter.
                    </p>
                </div>

                <div class="mt-5 flex items-center gap-2 border-t border-gray-100 pt-4">
                    <span class="material-icon text-blue-600">groups</span>
                    <span class="text-xs text-gray-500">Learn together. Grow together.</span>
                </div>
            </div>

            <div class="ml-12 mt-6 rotate-[2deg] rounded-2xl border border-white/20 bg-white/10 p-4 backdrop-blur-md">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/20">
                        <span class="material-icon text-xl">lightbulb</span>
                    </div>

                    <div>
                        <p class="text-sm font-semibold">Share Your Ideas</p>
                        <p class="text-xs text-blue-100">Every perspective matters.</p>
                    </div>

                    <span class="material-icon ml-auto text-2xl text-yellow-200">auto_awesome</span>
                </div>
            </div>
        </div>

        <div class="relative z-10">
            <h1 class="max-w-lg text-3xl font-bold leading-tight tracking-tight">
                Find your people.<br>
                <span class="text-blue-200">Build your future.</span>
            </h1>
            <p class="mt-4 max-w-md text-sm leading-6 text-blue-100">
                Join a community where students connect, share knowledge, and make things happen together.
            </p>
        </div>
    </section>

    <!-- bagian kanan -->
    <section class="flex min-h-screen items-center justify-center px-6 py-6 sm:px-12">
        <div class="w-full max-w-md">
            <a href="/" class="mb-6 inline-flex lg:hidden">
                <img src="{{ asset('image/removebg-logo.png') }}" alt="Karsa" class="h-9 w-auto">
            </a>

            <div>
                <h2 class="text-3xl font-bold tracking-tight text-gray-900">
                    Create your account
                </h2>
                <p class="mt-2 text-sm text-gray-500">
                    Join Karsa and start connecting with other students.
                </p>
            </div>

            <!-- form register -->
            <form action="{{ route('register.store') }}" method="POST" class="mt-5 space-y-3">
                @csrf

                <!-- Full Name -->
                <div>
                    <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700">
                        Full Name
                    </label>

                    <input id="name" name="name" type="text"
                        value="{{ old('name') }}"
                        placeholder="Enter your full name"
                        required
                        class="w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-50">

                    @error('name')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Student Email -->
                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700">
                        Student Email
                    </label>

                    <input id="email" name="email" type="email"
                        value="{{ old('email') }}"
                        placeholder="you@student.ac.id"
                        required
                        class="w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-50">

                    @error('email')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="mb-1.5 block text-sm font-medium text-gray-700">
                        Password
                    </label>

                    <input id="password" name="password" type="password"
                        placeholder="Create a password"
                        required minlength="8"
                        class="w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-50">

                    @error('password')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-gray-700">
                        Confirm Password
                    </label>

                    <input id="password_confirmation" name="password_confirmation"
                        type="password"
                        placeholder="Confirm your password"
                        required
                        class="w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-50">
                </div>

                <!-- Terms of Service -->
                <div class="flex items-start gap-2 pt-1">
                    <input id="terms" name="terms" type="checkbox"
                        value="1"
                        {{ old('terms') ? 'checked' : '' }}
                        required
                        class="mt-0.5 h-4 w-4 rounded border-gray-300 accent-blue-600">

                    <label for="terms" class="text-xs leading-5 text-gray-500">
                        I agree to the
                        <a href="#" class="font-medium text-blue-600 hover:text-blue-700">
                            Terms of Service
                        </a>
                        and
                        <a href="#" class="font-medium text-blue-600 hover:text-blue-700">
                            Privacy Policy
                        </a>.
                    </label>
                </div>

                @error('terms')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror

                <!-- Register Button -->
                <button type="submit" class="w-full rounded-xl bg-blue-600 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 hover:shadow-md">
                    Create Account
                </button>
            </form>

            <!-- link ke login -->
            <p class="mt-4 text-center text-sm text-gray-500">
                Already have an account?
                <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:text-blue-700">
                    Sign in
                </a>
            </p>

            <p class="mt-5 text-center text-xs text-gray-400">
                &copy; {{ date('Y') }} Karsa. Built for students, by students.
            </p>
        </div>
    </section>
</div>
@endsection