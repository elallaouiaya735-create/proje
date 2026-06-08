<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Modifier le livre</title>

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

        aside {
            background-color: rgba(147, 197, 253, 0.9);
        }

        .card {
            background: rgba(255,255,255,0.95);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            padding: 30px;
            border-radius: 20px;
        }

        .input-field {
            width: 100%;
            padding: 12px 16px;
            border-radius: 10px;
            border: 1px solid #ddd;
            background: #f9fafb;
            font-size: 1rem;
            margin-bottom: 15px;
        }

        .input-field:focus {
            outline: none;
            border-color: #3b82f6;
            background: white;
        }

        button.update-btn {
            background-color: #3b82f6;
            color: white;
            padding: 12px 20px;
            border-radius: 10px;
            font-weight: bold;
            transition: 0.3s;
        }

        button.update-btn:hover {
            background-color: #2563eb;
        }

        .status {
            font-weight: bold;
            margin-bottom: 15px;
        }
    </style>
</head>

<body class="min-h-screen flex text-gray-800">

<!-- SIDEBAR -->
<aside class="w-64 border-l shadow-sm p-6 h-screen sticky top-0">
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
</aside>

<!-- MAIN CONTENT -->
<main class="flex-1 p-10 flex flex-col items-center">

    <!-- LOGO TOP -->



    @if(session('success'))
        <p class="status text-green-600">{{ session('success') }}</p>
    @endif

    <div class="card w-full max-w-lg">
        <form method="POST" action="{{ route('books.update', $book->id) }}" class="flex flex-col">
            @csrf
            @method('PUT')
         <div style="text-align: center; margin-bottom: 30px;">
    <img src="{{ asset('rem.png') }}"
         style="width: 500 px; max-width: 90%; height: auto; display: inline-block;">
</div>
<h2 class="text-2xl font-bold mb-6 text-center text-gray-800">
        Modifier le livre
    </h2>

            <input name="registration_number" value="{{ $book->registration_number }}" placeholder="Numéro d'enregistrement" class="input-field">
            <input name="author" value="{{ $book->author }}" placeholder="Auteur" class="input-field">
            <input name="title" value="{{ $book->title }}" placeholder="Titre du livre" class="input-field">
            <input name="material_type" value="{{ $book->material_type }}" placeholder="Type de document" class="input-field">
            <input name="publication_place" value="{{ $book->publication_place }}" placeholder="Lieu de publication" class="input-field">
            <input name="publisher" value="{{ $book->publisher }}" placeholder="Éditeur" class="input-field">
            <input type="date" name="publication_date" value="{{ $book->publication_date }}" class="input-field">
            <input name="parts" value="{{ $book->parts }}" placeholder="Parties" class="input-field">
            <input type="number" name="total_copies" value="{{ $book->total_copies }}" placeholder="Nombre d'exemplaires" class="input-field">

            <button type="submit" class="update-btn mt-4">Enregistrer les modifications</button>
        </form>
    </div>

</main>

</body>
</html>
