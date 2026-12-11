<div class="w-full sm:w-1/2 lg:w-1/4 p-4">
    <a href="{{ route('products.show', $product) }}" class="block group">
        <div class="relative overflow-hidden">
            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="w-full h-64 object-cover transform group-hover:scale-105 duration-500">
            @if ($product->isOnSale())
                <span class="absolute top-2 left-2 bg-red-500 text-white rounded-full px-2 py-1 text-sm">Sale</span>
            @endif
            <img src="{{ asset('img/heart.png') }}" alt="" class="absolute top-2 right-2 w-6 h-6">
        </div>
        <div class="p-2">
            <p class="text-lg font-serif group-hover:text-brand">{{ $product->name }}</p>
            <p class="text-sm text-gray-600">{{ \Illuminate\Support\Str::limit($product->description, 70) }}</p>
            <p class="text-lg font-bold text-right">
                @if ($product->isOnSale())
                    <span class="text-sm text-gray-400 line-through mr-1">${{ number_format($product->price, 2) }}</span>
                @endif
                ${{ number_format($product->currentPrice(), 2) }}
            </p>
        </div>
    </a>
</div>
