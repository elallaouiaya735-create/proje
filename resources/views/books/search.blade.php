<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Rechercher un livre</title>

    <script>
    tailwind.config = {
        theme: {
            extend: {},
        }
    }
</script>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background: linear-gradient(270deg, #a1c4fd, #c2e9fb, #b3d4fc, #91c9f7);
            background-size: 600% 600%;
            animation: gradientMove 20s ease infinite;
        }

        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        aside { background-color: rgba(147, 197, 253, 0.9); }

        .card {
            background: rgba(255,255,255,0.95);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }

        .input-field {
            width: 100%;
            padding: 12px 16px;
            border-radius: 10px;
            border: 1px solid #ddd;
            background: #f9fafb;
            font-size: 1rem;
            margin-bottom: 12px;
        }
        .input-field:focus {
            outline: none;
            border-color: #3b82f6;
            background: white;
        }

        button.search-btn {
            background-color: #3b82f6;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
        }
        button.search-btn:hover { background-color: #2563eb; }


        .close-btns {
            margin-top: 20px;
            padding: 10px 20px;
            border-radius: 12px;
            background-color: #ef4444;
            color: white;
            font-weight: bold;
            cursor: pointer;
            border: none;
        }
        .close-btns:hover { background-color: #dc2626; }


    </style>
</head>

<body class="min-h-screen flex text-gray-800">

<!-- SIDEBAR -->
<aside class="w-64 border-l shadow-sm p-6 h-screen sticky top-0 flex flex-col justify-between">
    <div>
        <div class="text-center mb-10">
            <img src="{{ asset('bibrem2.png') }}" class="w-28 mx-auto mb-4 bg-transparent">
            <h2 class="font-bold text-lg">Système de bibliothèque</h2>
        </div>

        <nav class="space-y-4 text-left">
      <a href="{{ route('books.index') }}" class="block px-4 py-2 rounded-lg hover:bg-blue-50 transition">
    📚 Tous les livres
</a>

<a href="{{ route('books.create') }}" class="block px-4 py-2 rounded-lg bg-blue-100 text-blue-700 font-semibold">
    ➕ Ajouter un livre
</a>

<a href="{{ route('books.search.page') }}" class="block px-4 py-2 rounded-lg hover:bg-blue-50 transition">
    🔍 Rechercher
</a>

<a href="{{ route('borrowed.notReturned') }}" class="block px-4 py-2 rounded-lg bg-blue-200 text-blue-700 font-semibold">
    📖 Livres empruntés
</a>

        </nav>
    </div>

 
</aside>

<!-- MAIN CONTENT -->
<main class="flex-1 p-10 flex flex-col items-center">



    <div class="card rounded-2xl p-10 w-full max-w-lg">
           <div class="flex justify-center mb-6">
        <img src="{{ asset('rem.png') }}" class="w-70 bg-transparent">
    </div>
        <h2 class="text-2xl font-bold text-center mb-6 text-gray-800">🔍 Rechercher un livre</h2>

        <form method="GET" action="{{ route('books.search') }}" class="flex flex-col">
            @csrf
            <input type="text" name="query" placeholder="Numéro d'enregistrement / Titre du livre / Auteur" required class="input-field">
            <button type="submit" class="search-btn mt-3">Rechercher</button>
        </form>
    </div>

</main>



</body>
</html>
