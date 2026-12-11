<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Furniture for every room') | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white text-gray-900 antialiased">
    <nav class="max-w-7xl mx-auto px-4">
        <div class="flex flex-wrap justify-between items-center gap-y-2 py-2">
            <a href="{{ route('home') }}"><img src="{{ asset('img/logo1.jpeg') }}" alt="Stop, get & furnish logo" class="h-14 w-14"></a>

            <div class="flex items-center space-x-5 text-sm md:text-base">
                <a href="{{ route('products.index') }}" class="hover:text-brand {{ request()->routeIs('products.*') ? 'text-brand' : '' }}">SHOP</a>
                <a href="{{ route('about') }}" class="hover:text-brand {{ request()->routeIs('about') ? 'text-brand' : '' }}">ABOUT</a>
            </div>

            <div class="flex items-center space-x-5">
                <form action="{{ route('products.index') }}" method="GET" class="hidden md:flex items-center border rounded px-2 py-1">
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search furniture" class="flex-grow outline-none px-2" aria-label="Search furniture">
                    <button type="submit" aria-label="Search">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-6 h-6 ml-2 fill-current"><path d="M10 18a7.952 7.952 0 0 0 4.897-1.688l4.396 4.396 1.414-1.414-4.396-4.396A7.952 7.952 0 0 0 18 10c0-4.411-3.589-8-8-8s-8 3.589-8 8 3.589 8 8 8zm0-14c3.309 0 6 2.691 6 6s-2.691 6-6 6-6-2.691-6-6 2.691-6 6-6z"/></svg>
                    </button>
                </form>
                <a href="#" aria-label="Wishlist"><img src="{{ asset('img/heart.png') }}" alt="" class="w-6 h-6"></a>
                <a href="#" aria-label="Shopping bag"><img src="{{ asset('img/shopping-bag.png') }}" alt="" class="w-6 h-6"></a>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="max-w-7xl mx-auto px-6 py-10 mt-8">
        <div class="flex flex-wrap justify-between gap-6">
            <div class="w-full md:w-2/5">
                <p class="font-serif text-lg">Stop, get</p>
                <p class="text-xl font-bold text-brand">&amp; <span class="text-black">furnish.</span></p>
                <p class="text-sm text-gray-600 mt-4">We create furniture, interiors &amp; accessories<br>with respect for people &amp; the environment.</p>
            </div>
            <div class="text-sm">
                <h2 class="font-semibold">Shop</h2>
                <ul class="text-gray-600 space-y-1 mt-1">
                    @foreach (['chairs', 'tables', 'sofas', 'beds'] as $category)
                        <li><a href="{{ route('products.index', ['category' => $category]) }}" class="hover:text-brand">{{ ucfirst($category) }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div class="text-sm">
                <h2 class="font-semibold">About us</h2>
                <ul class="text-gray-600 space-y-1 mt-1">
                    <li><a href="{{ route('about') }}" class="hover:text-brand">Our vision</a></li>
                    <li><a href="#" class="hover:text-brand">Terms of use</a></li>
                    <li><a href="#" class="hover:text-brand">Privacy policy</a></li>
                </ul>
            </div>
        </div>
        <p class="text-xs text-gray-400 mt-8">&copy; {{ date('Y') }} {{ config('app.name') }}</p>
    </footer>
</body>
</html>
