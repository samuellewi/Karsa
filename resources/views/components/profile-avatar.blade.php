@props(['user'])

@php
    $avatarPath = $user?->avatar;
    $supabaseUrl = config('services.supabase.url');
    $bucket = config('services.supabase.profile_bucket');
    $avatarUrl = filled($avatarPath) && filled($supabaseUrl) && filled($bucket)
        ? rtrim($supabaseUrl, '/') . '/storage/v1/object/public/' . $bucket . '/' . $avatarPath
        : null;
@endphp

<div {{ $attributes->class(['relative overflow-hidden']) }} aria-hidden="true">
    {{ $slot }}

    @if ($avatarUrl)
        <img src="{{ $avatarUrl }}" alt="" class="absolute inset-0 h-full w-full bg-inherit object-cover" onerror="this.remove()">
    @endif
</div>
