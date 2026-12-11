@extends('layouts.app')

@section('title', $product->name)

@section('content')
<section class="max-w-7xl mx-auto px-4 mt-6">
    <p class="text-sm">
        <a href="{{ route('home') }}" class="hover:text-brand">Home</a> &gt;
        <a href="{{ route('products.index', ['category' => $product->category]) }}" class="hover:text-brand">{{ $product->category }}</a> &gt;
        {{ $product->name }}
    </p>

    <div class="flex flex-col md:flex-row gap-8 mt-6">
        <div class="w-full md:w-2/3 border">
            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="w-full h-96 md:h-[32rem] object-cover">
        </div>
        <div class="w-full md:w-1/3">
            <h1 class="text-2xl font-semibold">{{ $product->name }}</h1>
            <p class="mt-2 text-gray-600">{{ $product->description }}</p>
            <p class="mt-6 text-3xl font-bold">
                ${{ number_format($product->currentPrice(), 2) }}
                @if ($product->isOnSale())
                    <span class="text-lg text-gray-400 line-through ml-2">${{ number_format($product->price, 2) }}</span>
                @endif
            </p>
            <div class="flex gap-3 mt-6">
                <button class="px-5 py-2 bg-brand text-white rounded hover:bg-brand-dark">Add to basket</button>
                <button class="px-5 py-2 border border-brand text-brand rounded hover:bg-yellow-50">Buy now</button>
            </div>
            <ul class="mt-8 divide-y border-t border-b text-gray-700">
                <li class="py-3">Home delivery</li>
                <li class="py-3">2-year guarantee</li>
                <li class="py-3">30-day returns</li>
            </ul>
        </div>
    </div>

    @if ($related->isNotEmpty())
        <h2 class="font-serif text-2xl mt-12">You may also like</h2>
        <div class="flex flex-wrap -mx-4">
            @foreach ($related as $product)
                @include('partials.product-card')
            @endforeach
        </div>
    @endif
</section>
@endsection
