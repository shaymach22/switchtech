@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-12">
    <h2 class="text-4xl">MA BOUTIQUE</h2>
    <a href="{{ route('products.create') }}" class="bg-[#FACC15] border-2 border-black px-6 py-2 font-black uppercase shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:translate-y-1 hover:shadow-none transition-all">
        + Nouveau Produit
    </a>
</div>

@if(session('success'))
    <div class="artistic-card bg-green-100 mb-8 font-bold text-green-800 border-green-500">{{ session('success') }}</div>
@endif

<div class="grid grid-cols-1 md:grid-cols-3 gap-8">
    @forelse($products as $product)
        <div class="artistic-card flex flex-col justify-between">
            <div>
                <div class="h-40 bg-gray-100 mb-4 rounded flex items-center justify-center">
                    <img src="{{ $product->image_url }}" class="max-h-full">
                </div>
                <h3 class="text-lg">{{ $product->title }}</h3>
                <p class="font-black">{{ $product->price }} DT</p>
            </div>
            <div class="mt-4 flex gap-2">
                <a href="{{ route('products.edit', $product->id) }}" class="flex-1 text-center bg-blue-500 text-white py-2 font-bold hover:bg-blue-600 transition-colors">Modifier</a>
                <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="flex-1" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full bg-red-500 text-white py-2 font-bold hover:bg-red-600 transition-colors">Supprimer</button>
                </form>
            </div>
        </div>
    @empty
        <div class="col-span-3 artistic-card p-12 text-center text-gray-500">
            Vous n'avez pas encore de produits en vente.
        </div>
    @endforelse
</div>
@endsection
