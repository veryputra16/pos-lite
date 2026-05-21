<x-filament::page>

    @php
        $categories = \App\Models\Category::all();
    @endphp

    <div class="grid grid-cols-12 gap-4 h-[85vh]">

        {{-- ================= LEFT SIDE ================= --}}
        <div class="col-span-8 space-y-4">

            {{-- SEARCH --}}
            <x-filament::card>

                <div class="grid grid-cols-4 gap-3">

                    {{-- SEARCH INPUT --}}
                    <div class="col-span-3 relative">

                        <input type="text" wire:model.live="search" wire:keydown.enter="addByBarcode"
                            placeholder="Search product / barcode" class="w-full rounded-xl border-gray-300 shadow-sm" />

                        {{-- SEARCH DROPDOWN --}}
                        @if (!empty($searchResults))

                            <div
                                class="absolute z-50 bg-white border w-full mt-2 rounded-xl shadow-lg max-h-96 overflow-auto">

                                @foreach ($searchResults as $product)
                                    <div wire:click="addProduct({{ $product['id'] }})"
                                        class="flex items-center justify-between p-3 hover:bg-gray-100 cursor-pointer border-b">

                                        {{-- LEFT --}}
                                        <div>

                                            <div class="font-semibold text-sm">
                                                {{ $product['name'] }}
                                            </div>

                                            <div class="text-xs text-gray-500">
                                                Barcode: {{ $product['barcode'] }}
                                            </div>

                                        </div>

                                        {{-- RIGHT --}}
                                        <div class="text-right">

                                            <div class="font-bold text-primary-600 text-sm">
                                                Rp {{ number_format($product['selling_price']) }}
                                            </div>

                                            <div class="text-xs text-gray-400">
                                                Stock: {{ $product['stock'] }}
                                            </div>

                                        </div>

                                    </div>
                                @endforeach

                            </div>

                        @endif

                    </div>

                    {{-- CATEGORY --}}
                    <div>

                        <select wire:model.live="categoryFilter" class="w-full rounded-xl border-gray-300">

                            <option value="">All Category</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">
                                    {{ $category->name }}
                                </option>
                            @endforeach

                        </select>

                    </div>

                </div>

            </x-filament::card>

            {{-- PRODUCT GRID
            <div class="grid grid-cols-4 gap-4 overflow-y-auto max-h-[70vh]">

                @foreach ($searchResults as $product)
                    <x-filament::card wire:click="addProduct({{ $product['id'] }})"
                        class="cursor-pointer hover:scale-105 transition">

                        <img src="{{ asset('storage/' . $product['image']) }}"
                            class="w-full h-32 object-cover rounded-lg">

                        <div class="mt-3">

                            <div class="font-bold line-clamp-1">
                                {{ $product['name'] }}
                            </div>

                            <div class="text-sm text-gray-500">
                                {{ $product['barcode'] }}
                            </div>

                            <div class="mt-2 font-bold text-primary-600">
                                Rp {{ number_format($product['selling_price']) }}
                            </div>

                            <div class="text-xs text-gray-400">
                                Stock: {{ $product['stock'] }}
                            </div>

                        </div>

                    </x-filament::card>
                @endforeach

            </div> --}}

        </div>

        {{-- ================= RIGHT SIDE / CART ================= --}}
        <div class="col-span-4">

            <x-filament::card class="h-full flex flex-col">

                {{-- HEADER --}}
                <div class="text-xl font-bold mb-4">
                    Cart
                </div>

                {{-- CART ITEMS --}}
                <div class="flex-1 overflow-y-auto space-y-3">

                    @forelse ($cart as $item)
                        <div class="border rounded-xl p-3">

                            <div class="flex gap-3">

                                {{-- IMAGE --}}
                                @if (!empty($item['image']))
                                    <img src="{{ asset('storage/' . $item['image']) }}"
                                        class="w-16 h-16 rounded-lg object-cover border">
                                @else
                                    <div
                                        class="w-16 h-16 rounded-lg bg-gray-100 flex items-center justify-center border">

                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-400"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">

                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M20 13V7a2 2 0 00-2-2h-3V3H9v2H6a2 2 0 00-2 2v6m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0H4" />

                                        </svg>

                                    </div>
                                @endif

                                {{-- INFO --}}
                                <div class="flex-1">

                                    <div class="font-semibold">
                                        {{ $item['name'] }}
                                    </div>

                                    <div class="text-sm text-gray-500">
                                        Rp {{ number_format($item['price']) }}
                                    </div>

                                    {{-- QTY --}}
                                    <div class="flex items-center gap-2 mt-2">

                                        <button wire:click="decreaseQty({{ $item['id'] }})"
                                            class="w-7 h-7 rounded bg-gray-200">
                                            -
                                        </button>

                                        <span class="font-bold">
                                            {{ $item['qty'] }}
                                        </span>

                                        <button wire:click="increaseQty({{ $item['id'] }})"
                                            class="w-7 h-7 rounded bg-gray-200">
                                            +
                                        </button>

                                    </div>

                                </div>

                                {{-- SUBTOTAL --}}
                                <div class="text-right">

                                    <div class="font-bold">
                                        Rp {{ number_format($item['price'] * $item['qty']) }}
                                    </div>

                                    <button wire:click="removeItem({{ $item['id'] }})"
                                        class="text-red-500 text-sm mt-2">
                                        Remove
                                    </button>

                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="text-center text-gray-400 py-10">
                            No item selected
                        </div>
                    @endforelse

                </div>

                {{-- SUMMARY --}}
                <div class="border-t pt-4 mt-4 space-y-4">

                    <div class="flex justify-between text-xl font-bold">
                        <span>Total</span>
                        <span>Rp {{ number_format($this->total) }}</span>
                    </div>

                    {{-- PAYMENT --}}
                    <input type="number" wire:model.live="payment" placeholder="Payment"
                        class="w-full rounded-xl border-gray-300" />

                    {{-- CHANGE --}}
                    <div class="flex justify-between font-semibold">

                        <span>Change</span>

                        <span class="text-success-600">
                            Rp {{ number_format($this->change) }}
                        </span>

                    </div>

                    {{-- CHECKOUT --}}
                    <x-filament::button wire:click="checkout" color="success" class="w-full">
                        Checkout
                    </x-filament::button>

                </div>

            </x-filament::card>

        </div>

    </div>

</x-filament::page>
