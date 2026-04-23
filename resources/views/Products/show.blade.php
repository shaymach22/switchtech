@extends('layouts.app')

@section('content')

@if(session('success'))
    <div class="bg-green-100 border-2 border-green-500 text-green-800 font-bold px-4 py-3 mb-6">
        ✅ {{ session('success') }}
    </div>
@endif

<div class="mb-6">
    <a href="{{ route('home') }}" class="font-bold border-b-2 border-black hover:text-gray-600 transition-colors">← Retour au catalogue</a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-12 mb-16">

    <div class="artistic-card bg-[#F4F4F1] flex items-center justify-center min-h-[400px]">
        @if($product->image_url)
            <img src="{{ $product->image_url }}" alt="{{ $product->title }}" class="max-w-full max-h-[400px] object-contain">
        @else
            <div class="text-gray-400 font-bold text-xl">Aucune image</div>
        @endif
    </div>

    <div class="flex flex-col justify-between">
        <div>
            <div class="flex items-center gap-4 mb-4">
                <span class="bg-[#FF6B6B] border-2 border-black px-3 py-1 font-black text-xs text-white uppercase">{{ $product->condition }}</span>
                <span class="font-bold text-gray-500 uppercase text-xs">{{ $product->category->name ?? 'Catégorie' }}</span>
            </div>

            <h1 class="text-4xl md:text-5xl font-black mb-4 uppercase">{{ $product->title }}</h1>

            <div class="text-3xl font-black mb-6">{{ $product->price }} DT</div>

            <p class="text-lg leading-relaxed mb-8">{{ $product->description }}</p>

            <div class="bg-white border-2 border-black p-4 mb-8">
                <h3 class="font-black uppercase mb-2">À propos du vendeur</h3>
                <p class="font-bold text-lg">{{ $product->seller->name ?? 'Vendeur inconnu' }}</p>
            </div>
        </div>

        <form action="{{ route('cart.add', $product) }}" method="POST">
            @csrf
            <button type="submit" class="w-full bg-[#A7F3D0] border-4 border-black px-6 py-4 text-xl font-black uppercase hover:bg-black hover:text-[#A7F3D0] transition-colors shadow-[4px_4px_0px_0px_rgba(0,0,0,1)]">
                Ajouter au panier
            </button>
        </form>
    </div>
</div>

<div class="border-t-4 border-black pt-12">
    <div class="flex items-end gap-4 mb-8">
        <h2 class="text-3xl font-black uppercase">Évaluations</h2>
        <span class="text-xl font-bold bg-black text-white px-3 py-1">{{ $product->reviews->count() }} avis</span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">

        <div>
            @forelse($product->reviews as $review)
                <div class="artistic-card mb-6 bg-white">
                    <div class="flex justify-between items-start mb-2">
                        <span class="font-bold">{{ $review->user->name ?? 'Utilisateur' }}</span>
                        <div class="flex text-[#FFD166] text-xl">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $review->rating)
                                    ★
                                @else
                                    <span class="text-gray-300">★</span>
                                @endif
                            @endfor
                        </div>
                    </div>
                    <span class="text-xs text-gray-400 font-bold mb-3 block">{{ $review->created_at->format('d/m/Y') }}</span>
                    @if($review->comment)
                        <p class="text-sm">{{ $review->comment }}</p>
                    @endif
                </div>
            @empty
                <div class="artistic-card bg-[#F4F4F1] text-center py-8">
                    <p class="font-bold text-gray-500">Aucun avis pour l'instant. Soyez le premier !</p>
                </div>
            @endforelse
        </div>

        <div>
            <div class="artistic-card bg-[#FFD166]">
                <h3 class="text-2xl font-black mb-6 uppercase">Laisser un avis</h3>

                @auth
                    @if($product->seller_id == auth()->id())
                        <p class="font-bold text-center">Vous ne pouvez pas noter votre propre produit.</p>
                    @else
                        <form action="{{ route('reviews.store', $product) }}" method="POST">
                            @csrf

                            <div class="mb-6">
                                <label class="block font-black uppercase text-sm mb-2">Note sur 5</label>
                                <div class="flex flex-row-reverse justify-end gap-2 text-3xl">
                                    <input type="radio" id="star5" name="rating" value="5" class="peer hidden" required />
                                    <label for="star5" class="cursor-pointer text-gray-300 peer-checked:text-black hover:text-black">★</label>

                                    <input type="radio" id="star4" name="rating" value="4" class="peer hidden" />
                                    <label for="star4" class="cursor-pointer text-gray-300 peer-checked:text-black hover:text-black">★</label>

                                    <input type="radio" id="star3" name="rating" value="3" class="peer hidden" />
                                    <label for="star3" class="cursor-pointer text-gray-300 peer-checked:text-black hover:text-black">★</label>

                                    <input type="radio" id="star2" name="rating" value="2" class="peer hidden" />
                                    <label for="star2" class="cursor-pointer text-gray-300 peer-checked:text-black hover:text-black">★</label>

                                    <input type="radio" id="star1" name="rating" value="1" class="peer hidden" />
                                    <label for="star1" class="cursor-pointer text-gray-300 peer-checked:text-black hover:text-black">★</label>
                                </div>
                                <style>
                                    /* CSS to handle hover state of previous stars in RTL flex context */
                                    label:hover ~ label { color: black; }
                                </style>
                                @error('rating')
                                    <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-6">
                                <label for="comment" class="block font-black uppercase text-sm mb-2">Commentaire (optionnel)</label>
                                <textarea name="comment" id="comment" rows="4" class="w-full border-2 border-black p-3 outline-none focus:bg-[#A7F3D0]" placeholder="Partagez votre expérience avec ce produit..."></textarea>
                                @error('comment')
                                    <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit" class="w-full bg-black text-[#FFD166] px-6 py-3 font-black uppercase hover:bg-white hover:text-black border-2 border-black transition-colors">
                                Publier mon avis
                            </button>
                        </form>
                    @endif
                @else
                    <div class="text-center">
                        <p class="font-bold mb-4">Vous devez être connecté pour laisser un avis.</p>
                        <a href="{{ route('login') }}" class="inline-block bg-black text-white px-6 py-2 font-bold hover:bg-white hover:text-black border-2 border-black transition-colors">Se connecter</a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</div>

@endsection
