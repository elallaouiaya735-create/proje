<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Détails du livre</title>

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
            border-radius: 20px;
            margin-bottom: 20px;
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

        button {
            background-color: #3b82f6;
            color: white;
            padding: 10px 18px;
            border-radius: 10px;
            font-weight: bold;
            transition: 0.3s;
            cursor: pointer;
        }

        button:hover {
            background-color: #2563eb;
        }

        .button-return {
            background-color: #10b981;
        }

        .button-return:hover {
            background-color: #059669;
        }

        .status {
            font-weight: bold;
            margin-bottom: 15px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #dbeafe;
            color: #1e40af;
        }

        td {
            background-color: rgba(255,255,255,0.9);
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

    <div class="flex justify-center mb-6">
        <img src="{{ asset('rem.png') }}" class="w-70 bg-transparent">
    </div>

    <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">{{ $book->title }}</h2>

    <div class="card w-full max-w-lg">
        <p class="mb-4 font-semibold">Copies disponibles : {{ $book->availableCopies() }} / {{ $book->total_copies }}</p>

        @if(session('error'))
            <p class="status text-red-600">{{ session('error') }}</p>
        @endif

        <form method="POST" action="{{ route('borrow.store') }}" class="flex flex-col">
            @csrf
            <input type="hidden" name="book_id" value="{{ $book->id }}">
            <input name="borrower_name" placeholder="Emprunteur" class="input-field" required>
            <input type="date" name="borrowed_at" class="input-field" required>
            <button type="submit">Emprunter</button>
        </form>
    </div>

    <h3 class="text-xl font-bold mt-8 mb-4 w-full max-w-lg">Historique des emprunts</h3>

    <div class="card w-full max-w-lg overflow-x-auto">
        <table>
            <thead>
                <tr>
                    <th>Emprunteur</th>
                    <th>Date d'emprunt</th>
                    <th>Date de retour</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($history as $borrow)
                    <tr>
                        <td>{{ $borrow->borrower_name }}</td>
                        <td>{{ $borrow->borrowed_at }}</td>
                        <td>{{ $borrow->returned_at ?? 'Non retourné' }}</td>
                        <td>
                            @if(!$borrow->returned_at)
                                <form method="POST" action="{{ route('borrow.return', $borrow->id) }}">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="button button-return">Retourner</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</main>

</body>
</html>
