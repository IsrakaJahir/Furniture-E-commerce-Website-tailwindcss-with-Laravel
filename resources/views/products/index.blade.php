@extends('layouts.app')

@section('title', $activeCategory ? ucfirst($activeCategory) : 'Shop')

@section('content')
<section class="max-w-7xl mx-auto px-4 mt-6">
    <h1 class="font-serif text-4xl">{{ $activeCategory ? ucfirst($activeCategory) : 'shop' }}</h1>
    <p class="mt-2 text-sm"><a href="{{ route('home') }}" class="hover:text-brand">Home</a> &gt; shop</p>

    <div class="flex flex-wrap gap-2 mt-6">
        <a href="{{ route('products.index') }}" class="px-4 py-2 rounded {{ $activeCategory ? 'bg-gray-200' : 'bg-brand text-white' }}">All</a>
        @foreach ($categories as $category)
            <a href="{{ route('products.index', ['category' => $category]) }}"
               class="px-4 py-2 rounded {{ $activeCategory === $category ? 'bg-brand text-white' : 'bg-gray-200 hover:bg-gray-300' }}">{{ ucfirst($category) }}</a>
        @endforeach
    </div>

    @if ($search)
        <p class="mt-4 text-gray-600">Results for "{{ $search }}"</p>
    @endif

    <div class="flex flex-wrap -mx-4 mt-6">
        @forelse ($products as $product)
            @include('partials.product-card')
        @empty
            <p class="px-4 text-gray-600">No products found.</p>
        @endforelse
    </div>
</section>
@endsection
