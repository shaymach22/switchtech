@extends('layouts.app')

@section('content')
<h2 class="text-4xl mb-8">MON PROFIL</h2>

<div class="artistic-card mb-12">
    <h3 class="text-xl mb-4">Mes Informations</h3>

    @if(session('success'))
        <div class="bg-[#A7F3D0] border-2 border-black p-4 mb-4 font-bold">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-bold mb-2">Nom :</label>
            <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" class="w-full border-2 border-black p-2 @error('name') border-red-500 @enderror">
            @error('name') <span class="text-red-500 text-sm font-bold">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block font-bold mb-2">Email :</label>
            <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" class="w-full border-2 border-black p-2 @error('email') border-red-500 @enderror">
            @error('email') <span class="text-red-500 text-sm font-bold">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block font-bold mb-2">Nouveau mot de passe (laisser vide pour ne pas modifier) :</label>
            <input type="password" name="password" class="w-full border-2 border-black p-2 @error('password') border-red-500 @enderror">
            @error('password') <span class="text-red-500 text-sm font-bold">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block font-bold mb-2">Confirmer le nouveau mot de passe :</label>
            <input type="password" name="password_confirmation" class="w-full border-2 border-black p-2">
        </div>

        <button type="submit" class="bg-[#FCD34D] px-6 py-2 border-2 border-black font-black hover:bg-black hover:text-white transition-colors">
            Mettre à jour
        </button>
    </form>
</div>

<h3 class="text-2xl mb-6">MES COMMANDES</h3>
<div class="space-y-6">
    @forelse($orders as $order)
        <div class="artistic-card">
            <div class="flex justify-between mb-4 border-b-2 border-black pb-2">
                <span class="font-bold">Commande #{{ $order->id }}</span>
                <span class="font-black">{{ $order->total }} DT</span>
            </div>
            <p class="text-sm">Statut : <span class="bg-[#A7F3D0] px-2 py-1 border border-black text-xs font-black">{{ $order->status }}</span></p>
        </div>
    @empty
        <p>Vous n'avez pas encore passé de commande.</p>
    @endforelse
</div>
@endsection
