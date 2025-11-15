<x-app-layout>
    <div class="container lg:w-2/3 xl:w-2/3 mx-auto">
        <h1 class="text-3xl font-bold mb-6">Seu carrinho</h1>

        <div x-data="{
            cartItems: {{
                json_encode(
                    $products->map(fn($product) => [
                        'id' => $product->id,
                        'slug' => $product->slug,
                        'image' => $product->image,
                        'title' => $product->title,
                        'price' => $product->price,
                        'quantity' => $cartItems[$product->id]['quantity'],
                        'href' => route('product.view', $product->slug),
                        'removeUrl' => route('cart.remove', $product),
                        'updateQuantityUrl' => route('cart.update-quantity', $product)
                    ])
                )
            }},
            userIsLoggedIn: {{ auth()->check() ? 'true' : 'false' }},
            get cartTotal() {
                return this.cartItems.reduce((accum, next) => accum + next.price * next.quantity, 0).toFixed(2)
            },

                sendToWhatsApp() {
                    if (!this.userIsLoggedIn) {
                    window.location.href = '/login';
                    return;
                }
                    const phoneNumber = '554284265015';
                    let message = 'Olá, gostaria de solicitar os seguintes itens do carrinho:%0A';

                    this.cartItems.forEach(item => {
                        message += `• ${item.title} (Qtd: ${item.quantity}) - R$${Number(item.price).toFixed(2)}%0A`;
                    });

                    message += `%0ATotal: R$${this.cartTotal}%0A`;
                    message += 'Aguardo confirmação. Obrigado!';

                    const whatsappUrl = `https://wa.me/${phoneNumber}?text=${message}`;
                    window.open(whatsappUrl, '_blank');
                }
            }" 

        class="bg-white p-4 rounded-lg shadow">
            <template x-if="cartItems.length">
                <div>
                    <template x-for="product of cartItems" :key="product.id">
                        <div x-data="productItem(product)">
                            <div
                                class="w-full flex flex-col sm:flex-row items-center gap-4 flex-1">
                                <a :href="product.href"
                                   class="w-36 h-32 flex items-center justify-center overflow-hidden">
                                    <img :src="product.image" class="object-cover" alt=""/>
                                </a>
                                <div class="flex flex-col justify-between flex-1">
                                    <div class="flex justify-between mb-3">
                                        <h3 x-text="product.title"></h3>
                                        <span class="text-lg font-semibold">
                                            $<span x-text="product.price"></span>
                                        </span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <div class="flex items-center">
                                            Quantidade:
                                            <input
                                                type="number"
                                                min="1"
                                                x-model="product.quantity"
                                                @change="changeQuantity()"
                                                class="ml-3 py-1 border-gray-200 focus:border-green-600 focus:ring-green-600 w-16"
                                            />
                                        </div>
                                        <a
                                            href="#"
                                            @click.prevent="removeItemFromCart()"
                                            class="text-green-600 hover:text-green-500"
                                        >Remover</a
                                        >
                                    </div>
                                </div>
                            </div>
                            <hr class="my-5"/>
                        </div>
                    </template>

                    <div class="border-t border-gray-300 pt-4">
                        <div class="flex justify-between">
                            <span class="font-semibold">Valor total</span>
                            <span id="cartTotal" class="text-xl" x-text="`$${cartTotal}`"></span>
                        </div>
                        <p class="text-gray-500 mb-6">
                            Para informações de frete, consulte via whatsapp:
                        </p>

                        <form action="{{route('cart.checkout')}}" method="post">
                            @csrf
                            <button
                                type="button"
                                class="bg-green-500 w-full py-3 text-lg mt-3 hover:bg-green-400""
                                @click="sendToWhatsApp()"
                            >
                                Realizar solicitação pelo WhatsApp
                            </button>
                        </form>
                    </div>
                </div>
            </template>
            <template x-if="!cartItems.length">
                <div class="text-center py-8 text-gray-500">
                    Não há itens no seu carrinho.
                </div>
            </template>

        </div>
    </div>
</x-app-layout>
