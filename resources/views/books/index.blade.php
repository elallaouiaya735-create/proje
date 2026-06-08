<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Tous les livres</title>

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

    a.button {
        background-color: #3b82f6;
        color: white;
        padding: 6px 12px;
        border-radius: 6px;
        text-decoration: none;
        transition: 0.3s;
        font-size: 0.85rem;
    }

    a.button:hover { background-color: #2563eb; }

    a.button.green {
        background-color: #10b981;
    }
    a.button.green:hover { background-color: #059669; }

    .button.red {
        background-color: #ef4444;
        color: white;
        border: none;
        padding: 6px 12px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 0.85rem;
        transition: 0.3s;
    }
    .button.red:hover { background-color: #dc2626; }

    .total-books {
        text-align: center;
        font-weight: bold;
        margin-bottom: 20px;
        font-size: 1.25rem;
        color: #1e40af;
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
    .close-btns:hover { background-color: #dc2626; }
</style>

</head>

<body class="min-h-screen flex text-gray-800">

<!-- SIDEBAR -->
<aside class="w-64 border-l shadow-sm p-6 h-screen sticky top-0 flex flex-col justify-between">
    <div>
        <div class="text-center mb-10">
            <img src="{{ asset('bibrem2.png') }}" >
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

   <!-- BOTTOM (LOGOUT BUTTON) -->
    <div class="mt-10">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-lg transition">
                🚪 Déconnexion
            </button>
        </form>
    </div>

</aside>

<!-- MAIN CONTENT -->
<main class="flex-1 p-10">
    <div class="card rounded-2xl p-8 overflow-x-auto">

        <div style="text-align: center; margin-bottom: 30px;">
    <img src="{{ asset('rem.png') }}"
         style="width: 500 px; max-width: 90%; height: auto; display: inline-block;">
</div>

        <div class="total-books">
            📚 Total des livres : {{ $books->count() }}
        </div>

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
                    <td>{{ $book->parts }}</td>
                    <td>{{ $book->availableCopies() }} / {{ $book->total_copies }}</td>
                    <td>
                        <div class="flex gap-1 justify-end">
                            <a href="{{ route('books.show', $book->id) }}" class="button">📜 Historique</a>
                            <a href="{{ route('books.edit', $book->id) }}" class="button green">✏️ Modifier</a>
                            <form method="POST" action="{{ route('books.delete', $book->id) }}" class="inline-block" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce livre ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="button red">🗑️ Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

    </div>
</main>



</body>
</html>
