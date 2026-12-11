@extends('layouts.app')

@section('title', 'About')

@section('content')
<section class="max-w-7xl mx-auto px-4 mt-6">
    <h1 class="font-serif text-4xl">about</h1>
    <div class="flex flex-col lg:flex-row gap-10 mt-8 items-center">
        <div class="w-full lg:w-1/2 text-gray-700 leading-relaxed space-y-4">
            <p>We create furniture, interiors and accessories with respect for people and the environment. Every piece in our catalogue is chosen to be comfortable to live with, honest in its materials and built to last.</p>
            <p>From a single reading chair to a complete living room, we help you find pieces that fit your space, your style and your budget.</p>
            <a href="{{ route('products.index') }}" class="inline-block mt-2 px-5 py-2 bg-brand text-white rounded-sm font-semibold">Visit the shop</a>
        </div>
        <img src="{{ asset('img/furniture4.jpg') }}" alt="Furnished interior" class="w-full lg:w-1/2 h-80 object-cover">
    </div>
</section>
@endsection
