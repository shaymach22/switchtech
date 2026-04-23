@extends('layouts.app')

@section('content')
<h2 class="text-4xl mb-8">VOTRE PANIER</h2>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
    <div class="lg:col-span-2 space-y-6">
        @if(count($cart) > 0)
            @foreach($cart as $id => $details)
                <div class="artistic-card flex gap-6 items-center">
                    <div class="w-24 h-24 bg-gray-100 p-2 flex-shrink-0">
                        <img src="{{ $details['image_url'] }}" class="w-full h-full object-contain">
                    </div>
                    <div class="flex-1 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                        <div>
                            <h4 class="font-black uppercase">{{ $details['title'] }}</h4>
                            <p class="font-bold">{{ $details['price'] }} DT</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <form action="{{ route('cart.update', $id) }}" method="POST" class="flex items-center">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="quantity" value="{{ $details['quantity'] }}" min="1" class="w-16 border-2 border-black p-1 text-center font-bold">
                                <button type="submit" class="ml-2 bg-[#FCD34D] px-2 py-1 border-2 border-black text-xs font-black hover:bg-black hover:text-white transition-colors">
                                    Mettre à jour
                                </button>
                            </form>

                            <form action="{{ route('cart.remove', $id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 text-white px-2 py-1 border-2 border-black text-xs font-black hover:bg-red-600 transition-colors" title="Retirer">
                                    X
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="artistic-card p-12 text-center">
                <p class="text-xl font-bold">Votre panier est vide.</p>
                <a href="/" class="mt-4 inline-block underline">Retourner au catalogue</a>
            </div>
        @endif
    </div>

    @if(count($cart) > 0)
    <div class="artistic-card h-fit">
        <h3 class="text-xl mb-4 border-b-2 border-black pb-2">Récapitulatif</h3>
        <div class="flex justify-between text-2xl font-black mb-6">
            <span>TOTAL</span>
            <span>
                {{ array_reduce($cart, function($carry, $item) {
                    return $carry + ($item['price'] * $item['quantity']);
                }, 0) }} DT
            </span>
        </div>
        <form action="{{ route('order.store') }}" method="POST">
            @csrf
            <button type="submit" class="w-full bg-black text-white py-4 font-black uppercase hover:bg-[#A7F3D0] hover:text-black transition-all">
                Commander
            </button>
        </form>
    </div>
    @endif
</div>
@endsection
