@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <h2 class="text-4xl mb-8">MODIFIER UN PRODUIT</h2>

    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="artistic-card flex flex-col gap-6">
        @csrf
        @method('PUT')
        <div>
            <label class="font-black uppercase text-xs">Titre du produit</label>
            <input type="text" name="title" value="{{ old('title', $product->title) }}" required class="w-full border-2 border-black p-3 mt-1 outline-none focus:bg-[#A7F3D0]">
        </div>

        <div>
            <label class="font-black uppercase text-xs">Description</label>
            <textarea name="description" required rows="4" class="w-full border-2 border-black p-3 mt-1 outline-none focus:bg-[#A7F3D0]">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="font-black uppercase text-xs">Prix (DT)</label>
                <input type="number" name="price" value="{{ old('price', $product->price) }}" step="0.01" required class="w-full border-2 border-black p-3 mt-1 outline-none focus:bg-[#A7F3D0]">
            </div>
            <div>
                <label class="font-black uppercase text-xs">Catégorie</label>
                <select name="category_id" class="w-full border-2 border-black p-3 mt-1 outline-none">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="font-black uppercase text-xs text-ink">Image du produit (Laisser vide pour ne pas modifier)</label>
            <input type="file" name="image" accept="image/*" class="w-full border-2 border-black p-3 mt-1 outline-none bg-white">
            <p class="text-[10px] text-gray-400 mt-1 uppercase">JPG, PNG ou WEBP (Max 2MB)</p>
            @if($product->image_url)
                <div class="mt-4">
                    <img src="{{ $product->image_url }}" alt="Image actuelle" class="w-32 h-32 object-cover border-2 border-black">
                </div>
            @endif
        </div>

        <button type="submit" class="bg-black text-white py-4 font-black uppercase hover:bg-[#A7F3D0] hover:text-black transition-all">
            Mettre à jour
        </button>
    </form>
</div>
@endsection
