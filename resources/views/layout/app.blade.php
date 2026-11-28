<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Karsa')</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,400,0,0"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white text-brand antialiased">

    @include('components.topbar')

    <div class="h-16"></div>

    <div class="flex items-stretch">

        @include('components.sidebar')

        <main class="min-w-0 flex-1 p-8">
            @yield('content')
        </main> 

    </div>

    @include('components.footer')
</body>
</html>
