<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un livre</title>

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
            background: linear-gradient(
                270deg,
                #90f1d1,
                #3f5ad1,
                #99e1e2,
                #6c2078
            );
            background-size: 600% 600%;
            animation: moveBg 18s ease infinite;
        }

        @keyframes moveBg {
            0%   { background-position: 0% 50%; }
            50%  { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .card {
            background: rgb(146, 177, 234);
            box-shadow: 0 20px 40px rgba(0, 40, 120, 0.15);
        }

        aside{
            background-color: #83aae6;
        }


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

        .close-btns:hover {
            background-color: #dc2626;
        }

        
    </style>


</head>

<body class="min-h-screen flex text-gray-800">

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

<main class="flex-1 flex items-center justify-center p-10">

    <div class="card rounded-2xl w-full max-w-4xl p-10">

     <div class="card rounded-2xl w-full max-w-4xl p-10">

        <div style="text-align: center; margin-bottom: 30px;">
    <img src="{{ asset('rem.png') }}"
         style="width: 500 px; max-width: 90%; height: auto; display: inline-block;">
</div>

    <!-- Messages -->
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 p-3 bg-red-100 text-red-800 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    <h1 class="text-2xl font-bold text-center mb-8 text-gray-700">
        Ajouter un nouveau livre
    </h1>

        <form method="POST" action="{{ route('books.store') }}" class="grid grid-cols-2 gap-6">
            @csrf

            <div>
                <label class="label">Numéro d'enregistrement</label>
                <input class="input" name="registration_number">
            </div>

            <div>
                <label class="label">Auteur</label>
                <input class="input" name="author">
            </div>

            <div class="col-span-2">
                <label class="label">Titre du livre</label>
                <input class="input" name="title">
            </div>

            <div>
                <label class="label">Type de document</label>
                <input class="input" name="material_type">
            </div>

            <div>
                <label class="label">Lieu de publication</label>
                <input class="input" name="publication_place">
            </div>

            <div>
                <label class="label">Éditeur</label>
                <input class="input" name="publisher">
            </div>

            <div>
                <label class="label">Date de publication</label>
                <input type="date" class="input" name="publication_date">
            </div>

            <div>
                <label class="label">Parties</label>
                <input class="input" name="parts">
            </div>

            <div>
                <label class="label">Nombre d'exemplaires</label>
                <input type="number" class="input" name="total_copies">
            </div>

            <button class="col-span-2 mt-6 bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl font-semibold transition">
                Enregistrer le livre        
            </button>
        </form>
    </div>
</main>



<style>
    .label {
        display: block;
        margin-bottom: 6px;
        font-size: 14px;
        color: #555;
    }

    .input {
        width: 100%;
        padding: 12px;
        border-radius: 10px;
        border: 1px solid #ddd;
        background: #f9fafb;
    }

    .input:focus {
        outline: none;
        border-color: #3b82f6;
        background: white;
    }
</style>

</body>
</html>
