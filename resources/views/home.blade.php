@extends('layouts.app')

@section('content')
{{-- hero with category picker --}}
<section class="flex flex-col lg:flex-row justify-between lg:items-center mt-3 mx-4">
    <div class="w-full lg:w-3/12">
        <div class="mt-6 lg:mt-10 ml-2 lg:ml-8">
            <p class="font-serif text-3xl">Stop, get</p>
            <p class="text-4xl font-bold text-brand">&amp; <span class="text-black">furnish.</span></p>
            <p class="mt-6 lg:mt-36 font-semibold">We create furniture, interiors<br>&amp; accessories with respect<br>for people &amp; the environment.</p>
            <a href="{{ route('products.index') }}" class="inline-block mt-6 px-5 py-2 bg-brand text-white rounded-sm text-lg font-semibold transform hover:scale-105 duration-500">Catalog</a>
        </div>
    </div>
    <div class="w-full lg:w-9/12 lg:pl-24">
        <div class="flex items-start mt-10">
            <div class="flex flex-col space-y-1 mr-5" id="hero-categories">
                @foreach (['Tables' => 'furniture1.jpg', 'Chairs' => 'furniture2.jpg', 'Beds' => 'furniture3.jpg', 'Interiors' => 'furniture4.jpg', 'Sofas' => 'furniture5.jpg'] as $label => $img)
                    <button type="button" class="text-right text-sm hover:text-brand {{ $loop->first ? 'text-brand font-semibold' : '' }}" data-image="{{ asset('img/' . $img) }}">{{ $label }}</button>
                @endforeach
            </div>
            <img id="hero-image" class="w-full max-w-2xl" src="{{ asset('img/furniture1.jpg') }}" alt="Furniture in a living space">
        </div>
    </div>
</section>

{{-- editorial banners --}}
<section class="w-full mt-12 px-4 md:px-10 space-y-4">
    @foreach ([['heroimage2.jpg', 'Furniture serves both functional and aesthetic purposes in a living space, providing comfort and enhancing the overall design. From sleek modern pieces to classic, timeless designs, furniture choices can reflect personal style and transform the ambiance of any room.'],
               ['heroimage1.jpg', 'Furniture is essential for creating a comfortable and organized living environment, offering both utility and style. Whether it is a cozy sofa, a sturdy dining table or elegant shelving, the right furniture can enhance the functionality and aesthetics of any space.']] as [$img, $text])
        <div class="relative w-full h-80 md:h-64">
            <img src="{{ asset('img/' . $img) }}" alt="" class="w-full h-full object-cover">
            <div class="absolute inset-0 p-4 bg-gradient-to-r from-black to-transparent w-full md:w-1/2 flex flex-col items-start justify-center">
                <p class="text-white text-sm font-serif">{{ $text }}</p>
                <a href="{{ route('products.index') }}" class="text-white text-sm font-serif mt-4 underline">See more</a>
            </div>
        </div>
    @endforeach
</section>

{{-- new arrivals --}}
<section class="max-w-7xl mx-auto mt-12 px-2">
    <h2 class="font-serif text-2xl px-4">New arrivals</h2>
    <div class="flex flex-wrap">
        @foreach ($newArrivals as $product)
            @include('partials.product-card')
        @endforeach
    </div>
</section>

{{-- featured product --}}
@if ($featured)
<section class="px-4 md:px-10 mt-6">
    <div class="relative w-full h-96">
        <img src="{{ asset($featured->image) }}" alt="{{ $featured->name }}" class="w-full h-full object-cover">
        <a href="{{ route('products.show', $featured) }}" class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-gray-200 bg-opacity-90 p-6 rounded-md text-center hover:bg-white">
            <p class="text-xl font-semibold">{{ $featured->name }}</p>
            <p class="text-gray-600">${{ number_format($featured->currentPrice(), 2) }}</p>
            <p class="text-gray-600 text-sm max-w-xs">{{ $featured->description }}</p>
        </a>
    </div>
</section>
@endif

{{-- on sale --}}
<section class="max-w-7xl mx-auto mt-12 px-2">
    <h2 class="font-serif text-2xl px-4">On sale</h2>
    <div class="flex flex-wrap">
        @foreach ($onSale as $product)
            @include('partials.product-card')
        @endforeach
    </div>
</section>

{{-- newsletter --}}
<section class="px-4 md:px-10 pt-8">
    <div class="relative w-full h-96">
        <img src="{{ asset('img/heroimage4.jpg') }}" alt="" class="w-full h-full object-cover">
        <div class="absolute left-0 md:left-10 top-1/2 transform -translate-y-1/2 p-6">
            <h2 class="text-xl font-bold text-white">Stay with us</h2>
            <p class="text-white">Subscribe to our newsletter to stay updated on our latest products and promotions.</p>
            <form class="flex mt-4" onsubmit="event.preventDefault(); this.querySelector('button').textContent = 'Thank you!';">
                <input type="email" required placeholder="Enter your email address" class="w-full sm:w-3/4 p-2" aria-label="Email address">
                <button class="bg-brand text-white rounded-sm px-4 py-2">Subscribe</button>
            </form>
        </div>
    </div>
</section>
@endsection
