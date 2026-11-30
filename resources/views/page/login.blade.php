@extends('layout.auth')

@section('title', 'Login | Karsa')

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
            <div class="rotate-[-3deg] rounded-2xl border border-white/20 bg-white p-5 text-gray-900 shadow-2xl shadow-blue-950/20">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 text-blue-600">
                        <span class="material-icon">forum</span>
                    </div>

                    <div>
                        <p class="text-sm font-semibold">Programming Hub</p>
                        <p class="text-xs text-gray-400">Student community</p>
                    </div>

                    <span class="ml-auto rounded-full bg-green-50 px-2 py-1 text-xs font-medium text-green-600">
                        Active
                    </span>
                </div>

                <div class="mt-5">
                    <p class="text-sm font-semibold">
                        How do you guys manage large datasets in Python?
                    </p>
                    <p class="mt-2 text-sm leading-6 text-gray-500">
                        I'm currently working with a dataset containing over 100k rows. Any tips for efficient processing?
                    </p>
                </div>

                <div class="mt-5 flex items-center gap-4 border-t border-gray-100 pt-4 text-xs text-gray-400">
                    <span class="flex items-center gap-1">
                        <span class="material-icon text-base">favorite</span>
                        24
                    </span>
                    <span class="flex items-center gap-1">
                        <span class="material-icon text-base">chat_bubble</span>
                        8 replies
                    </span>
                </div>
            </div>

            <div class="ml-12 mt-6 rotate-[2deg] rounded-2xl border border-white/20 bg-white/10 p-4 backdrop-blur-md">
                <div class="flex items-center gap-3">
                    <div class="flex -space-x-2">
                        <div class="flex h-9 w-9 items-center justify-center rounded-full border-2 border-[#2457E7] bg-orange-200 text-xs font-bold text-orange-700">A</div>
                        <div class="flex h-9 w-9 items-center justify-center rounded-full border-2 border-[#2457E7] bg-purple-200 text-xs font-bold text-purple-700">R</div>
                        <div class="flex h-9 w-9 items-center justify-center rounded-full border-2 border-[#2457E7] bg-green-200 text-xs font-bold text-green-700">D</div>
                    </div>

                    <div>
                        <p class="text-sm font-semibold">Ideas grow together.</p>
                        <p class="text-xs text-blue-100">Connect &middot; Learn &middot; Collaborate</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="relative z-10">
            <h1 class="max-w-lg text-3xl font-bold leading-tight tracking-tight">
                Your ideas deserve<br>
                <span class="text-blue-200">a community.</span>
            </h1>
            <p class="mt-4 max-w-md text-sm leading-6 text-blue-100">
                Connect with students, exchange knowledge, and turn ideas into something meaningful.
            </p>
        </div>
    </section>

    <!-- bagian kanan (login) -->
    <section class="flex min-h-screen items-center justify-center px-6 py-12 sm:px-12">
        <div class="w-full max-w-md">

            <!-- mobile logo -->
            <a href="/" class="mb-10 inline-flex lg:hidden">
                <img src="{{ asset('image/removebg-logo.png') }}" alt="Karsa" class="h-9 w-auto">
            </a>

            <!-- form heading -->
            <div>
                <h2 class="text-3xl font-bold tracking-tight text-gray-900">
                    Welcome back
                </h2>
                <p class="mt-2 text-sm text-gray-500">
                    Sign in to continue your journey with Karsa.
                </p>
            </div>

            <!-- notifikasi register berhasil -->
            @if (session('success'))
                <div role="status" class="mt-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <!-- form login -->
            <form action="{{ route('login.authenticate') }}" method="POST" class="mt-8 space-y-5">
                @csrf

                <!-- Student Email -->
                <div>
                    <label for="email" class="mb-2 block text-sm font-medium text-gray-700">
                        Student Email
                    </label>

                    <input id="email" name="email" type="email"
                        value="{{ old('email') }}"
                        placeholder="you@student.ac.id"
                        required
                        autocomplete="email"
                        class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-50">

                    @error('email')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <div class="mb-2 flex items-center justify-between">
                        <label for="password" class="block text-sm font-medium text-gray-700">
                            Password
                        </label>

                        <span class="cursor-not-allowed text-sm font-medium text-gray-400" title="Coming soon">
                            Forgot password?
                        </span>
                    </div>

                    <input id="password" name="password" type="password"
                        placeholder="Enter your password"
                        required
                        autocomplete="current-password"
                        class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-50">

                    @error('password')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="flex items-center gap-2">
                    <input id="remember" type="checkbox"
                        disabled
                        class="h-4 w-4 cursor-not-allowed rounded border-gray-300 accent-blue-600">

                    <label for="remember" class="text-sm text-gray-400">
                        Remember me
                    </label>
                </div>

                <!-- Login Button -->
                <button type="submit" class="w-full rounded-xl bg-blue-600 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 hover:shadow-md">
                    Sign In
                </button>
            </form>

            <!-- link ke register -->
            <p class="mt-7 text-center text-sm text-gray-500">
                Don't have an account?
                <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:text-blue-700">
                    Create account
                </a>
            </p>

            <p class="mt-12 text-center text-xs text-gray-400">
                &copy; {{ date('Y') }} Karsa. Built for students, by students.
            </p>
        </div>
    </section>
</div>

@endsection