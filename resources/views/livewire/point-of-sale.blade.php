<div class="flex h-screen">
    <div class="w-2/3 p-4 bg-gray-100">
        <div class="mb-4">
            <input type="text" wire:model.live="search" placeholder="Search product..." class="w-full rounded-md shadow-sm">
        </div>
        <div class="grid grid-cols-3 gap-4">
            @foreach($products as $product)
            <div wire:click="addToCart({{ $product->id }})" class="p-4 bg-white rounded-lg shadow-md cursor-pointer hover:bg-gray-50">
                <h3 class="font-semibold">{{ $product->name }}</h3>
                <p class="text-gray-600">${{ number_format($product->price, 2) }}</p>
            </div>
            @endforeach
        </div>
    </div>

    <div class="w-1/3 p-4 bg-white border-l">
        <h2 class="text-xl font-bold mb-4">Shopping Cart</h2>
        <ul>
            @foreach($cart as $item)
            <li class="flex justify-between items-center mb-2">
                <span>{{ $item['product']->name }} ({{ $item['quantity'] }})</span>
                <span>${{ number_format($item['price'] * $item['quantity'], 2) }}</span>
            </li>
            @endforeach
        </ul>
        <div class="mt-4 pt-4 border-t">
            <div class="flex justify-between font-bold text-lg">
                <span>Total:</span>
                <span>${{ number_format($total, 2) }}</span>
            </div>
            <button wire:click="checkout" class="w-full mt-4 py-2 bg-green-500 text-white font-bold rounded-md">
                Complete Sale
            </button>
        </div>
    </div>
</div>
@extends('layouts.app')
