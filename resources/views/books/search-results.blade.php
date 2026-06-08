<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Résultats de recherche</title>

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
            padding: 20px;
            border-radius: 15px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #dbeafe;
            color: #1e40af;
        }

        td {
            background-color: rgba(255,255,255,0.9);
        }

        .button {
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.85rem;
            margin-left: 5px;
            transition: 0.3s;
        }

        .button.history {
            background-color: #3b82f6;
            color: white;
        }

        .button.history:hover {
            background-color: #2563eb;
        }

        .button.edit {
            background-color: #10b981;
            color: white;
        }

        .button.edit:hover {
            background-color: #059669;
        }

        .button.delete {
            background-color: #ef4444;
            color: white;
            border: none;
        }

        .button.delete:hover {
            background-color: #dc2626;
        }

        .status {
            font-weight: bold;
            margin-bottom: 10px;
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
<main class="flex-1 p-10">



    @if(session('success'))
        <p class="status text-green-600">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p class="status text-red-600">{{ session('error') }}</p>
    @endif

    @if($books->count() == 0)
        <p class="status text-gray-700">Aucun résultat trouvé.</p>
    @else
        <div class="card overflow-x-auto">
              <div class="flex justify-center mb-6">
        <img src="{{ asset('rem.png') }}" class="w-70 bg-transparent">
    </div>

    <h2 class="text-2xl font-bold mb-4 text-center text-gray-800">
        Résultats de recherche pour : "{{ $query }}"
    </h2>
            <table>
                <thead>
                    <tr>
                        <th>Numéro d'enregistrement</th>
                        <th>Auteur</th>
                        <th>Titre du livre</th>
                        <th>Type de document</th>
                        <th>Lieu de publication</th>
                        <th>Éditeur</th>
                        <th>Date de publication</th>
                        <th>Parties</th>
                        <th>Copies disponibles</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($books as $book)
                        <tr>
                            <td>{{ $book->registration_number }}</td>
                            <td>{{ $book->author }}</td>
                            <td>{{ $book->title }}</td>
                            <td>{{ $book->material_type }}</td>
                            <td>{{ $book->publication_place }}</td>
                            <td>{{ $book->publisher }}</td>
                            <td>{{ $book->publication_date }}</td>
                            <td>{{ $book->parts ?? '—' }}</td>
                            <td>{{ $book->availableCopies() }} / {{ $book->total_copies }}</td>
                            <td>
                                <div class="flex gap-1 justify-end">
                                    <a href="{{ route('books.show', $book->id) }}" class="button history">📜 Historique</a>
                                    <a href="{{ route('books.edit', $book->id) }}" class="button edit">✏️ Modifier</a>
                                    <form method="POST" action="{{ route('books.delete', $book->id) }}" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce livre ?');" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="button delete">🗑️ Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

</main>

</body>
</html>
