<!DOCTYPE html>
<html lang="fr text-ink">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SwitchTech - @yield('title', 'Accueil')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;900&family=Inter:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F4F4F1; color: #1A1A1A; }
        h1, h2, h3 { font-family: 'Outfit', sans-serif; font-weight: 900; text-transform: uppercase; letter-spacing: -2px; }
        .artistic-card { background: white; border: 2px solid black; padding: 1.5rem; transition: transform 0.2s; position: relative; }
        .artistic-card:hover { transform: translateY(-4px); box-shadow: 4px 4px 0px black; }
    </style>
</head>
<body>
    <nav class="h-16 border-b-2 border-black flex items-center justify-between px-8 bg-white sticky top-0 z-50">
        <a href="/" class="text-2xl font-black italic tracking-tighter flex items-center gap-2 text-ink">
            <div class="w-8 h-8 bg-[#A7F3D0] border-2 border-black rounded-full flex items-center justify-center not-italic">
                <span class="text-xs">S</span>
            </div>
            SwitchTech
        </a>
        <div class="flex gap-6 font-bold text-sm items-center">
            @auth
                <a href="{{ route('products.mystore') }}" class="hover:underline font-black text-[#A7F3D0] bg-black px-2 py-1 uppercase text-[10px]">Ma Boutique</a>
                <a href="/profile" class="hover:underline text-ink">Mon Profil</a>
                <form action="{{ route('logout') }}" method="POST">@csrf <button type="submit" class="text-ink hover:text-red-500">Déconnexion</button></form>
            @else
                <a href="{{ route('login') }}" class="hover:underline text-ink">Connexion</a>
                <a href="{{ route('register') }}" class="bg-black text-white px-4 py-2 border-2 border-black hover:bg-white hover:text-black transition-all">
                    S'inscrire
                </a>
            @endauth
            <a href="/cart" class="p-2 border-2 border-black rounded-lg bg-[#FACC15] shadow-[2px_2px_0px_0px_rgba(0,0,0,1)]">🛒</a>
        </div>
    </nav>

    <main class="p-8">
        @yield('content')
    </main>

    <footer class="bg-black text-white p-4 text-center text-[10px] font-mono tracking-widest uppercase">
        © 2024 SwitchTech - Made for DS2 Project
    </footer>
</body>
</html>
