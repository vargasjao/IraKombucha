<?php
/** @var \Illuminate\Database\Eloquent\Collection $products */
?>

<x-app-layout>
    <?php if ($products->count() === 0): ?>
        <div class="text-center text-gray-600 py-16 text-xl">
            Não há produtos publicados
        </div>
    <?php else: ?>
        <div
            class="grid gap-8 grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-3 p-5 h-full">
            @foreach($products as $product)
                <!-- Product Item -->
                <div
                    x-data="productItem({{ json_encode([
                        'id' => $product->id,
                        'slug' => $product->slug,
                        'image' => $product->image,
                        'title' => $product->title,
                        'price' => $product->price,
                        'addToCartUrl' => route('cart.add', $product)
                    ]) }})"
                    class="border border-1 border-gray-200 rounded-md hover:border-green-600 transition-colors bg-white flex flex-col h-full"
                >
                    <a href="{{ route('product.view', $product->slug) }}"
                       class="aspect-w-3 aspect-h-2 block overflow-hidden">
                        <img
                            src="{{ $product->image }}"
                            alt=""
                            class="object-cover rounded-lg hover:scale-105 hover:rotate-1 transition-transform"
                        />
                    </a>
                    <div class="p-4">
                        <h3 class="text-lg">
                            <a href="{{ route('product.view', $product->slug) }}">
                                {{$product->title}}
                            </a>
                        </h3>
                        <h5 class="font-bold">${{$product->price}}</h5>
                    </div>
                    <div class="flex py-3 px-4 mt-auto">
                        <button class="btn-primary" @click="addToCart()">
                            Adicionar ao carrinho
                        </button>
                    </div>
                </div>
                <!--/ Product Item -->
            @endforeach
        </div>
        <div style="pointer-events: none;">
            <div class="fixed left-0 bottom-0 w-full bg-white border-t border-gray-200 z-50 flex flex-col items-center py-2" style="pointer-events: auto;">
                <div class="mb-2 text-gray-700 text-sm">
                    Exibindo de {{ $products->firstItem() }} até {{ $products->lastItem() }} de {{ $products->total() }} produtos
                </div>
                <div>
                    {{ $products->links('vendor.pagination.custom') }}
                </div>
            </div>
        </div>
        <div class="h-20"></div>
    <?php endif; ?>
</x-app-layout>
