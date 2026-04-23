@extends('layouts.app')

@section('content')

@if(session('success'))
    <div class="bg-green-100 border-2 border-green-500 text-green-800 font-bold px-4 py-3 mb-6">
        ✅ {{ session('success') }}
    </div>
@endif

<div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-12 gap-6">
    <div>
        <h1 class="text-6xl md:text-8xl italic">DEALS OF THE DAY.</h1>
        <p class="text-xl font-medium mt-2">Le reconditionné, c'est mieux que le neuf.</p>
    </div>

    <form action="{{ route('home') }}" method="GET" class="flex flex-col sm:flex-row gap-4 w-full md:w-auto">
        <input type="text" name="search" placeholder="Rechercher..." value="{{ request('search') }}" class="border-2 border-black p-2 outline-none focus:bg-[#A7F3D0]">

        <select name="category" class="border-2 border-black p-2 outline-none focus:bg-[#A7F3D0]">
            <option value="">Toutes les catégories</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <select name="sort" class="border-2 border-black p-2 outline-none focus:bg-[#A7F3D0]">
            <option value="date_desc" {{ request('sort') == 'date_desc' ? 'selected' : '' }}>Plus récent</option>
            <option value="date_asc" {{ request('sort') == 'date_asc' ? 'selected' : '' }}>Plus ancien</option>
            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Prix croissant</option>
            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Prix décroissant</option>
        </select>

        <button type="submit" class="bg-black text-white px-4 py-2 font-bold hover:bg-[#A7F3D0] hover:text-black transition-colors border-2 border-black">
            Filtrer
        </button>
    </form>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-8">
    @foreach($products as $product)
    <div class="artistic-card">
        <div class="absolute -top-3 -right-3 bg-[#FF6B6B] border-2 border-black px-3 py-1 font-black text-xs rotate-6 text-white text-uppercase">
            {{ $product->condition }}
        </div>
        <a href="{{ route('product.show', $product) }}">
            <div class="h-48 bg-[#F4F4F1] rounded mb-4 flex items-center justify-center transition-transform hover:scale-105">
                <img src="{{ $product->image_url }}" alt="" class="max-h-full">
            </div>
            <h3 class="text-xl mb-1 hover:underline">{{ $product->title }}</h3>
        </a>
        <p class="text-sm text-gray-500 mb-4">{{ Str::limit($product->description, 50) }}</p>
        <div class="flex justify-between items-end">
            <span class="text-2xl font-black">{{ $product->price }} DT</span>
            <form action="{{ route('cart.add', $product) }}" method="POST">
                @csrf
                <button type="submit" class="border-2 border-black px-4 py-1 font-bold hover:bg-[#A7F3D0]">Ajouter</button>
            </form>
        </div>
    </div>
    @endforeach
</div>

@endsection
