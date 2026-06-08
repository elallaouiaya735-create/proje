<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Livres empruntés non retournés</title>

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
            padding: 20px;
            border-radius: 20px;
            margin-bottom: 20px;
        }

        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid black; padding: 10px; text-align: left; }
        th { background-color: #dbeafe; color: #1e40af; }
        td { background-color: rgba(255,255,255,0.9); }

        button.return-btn {
            background-color: #10b981;
            color: white;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.85rem;
            cursor: pointer;
            transition: 0.3s;
        }
        button.return-btn:hover { background-color: #059669; }

       */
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

<!-- Sidebar -->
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

<!-- Main Content -->
<main class="flex-1 p-10 flex flex-col items-center">

    <div class="flex justify-center mb-6">
        <img src="{{ asset('rem.png') }}" class="w-70 bg-transparent">
    </div>

    <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">
        Livres empruntés non retournés
    </h2>

    <div class="card w-full max-w-5xl overflow-x-auto">
        <table>
            <thead>
                <tr>
                    <th>Titre du livre</th>
                    <th>Numéro d’enregistrement</th>
                    <th>Emprunteur</th>
                    <th>Date d’emprunt</th>
                    <th>Date de retour</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($borrowedBooks as $borrow)
                    <tr>
                        <td>{{ $borrow->book->title }}</td>
                        <td>{{ $borrow->book->registration_number }}</td>
                        <td>{{ $borrow->borrower_name }}</td>
                        <td>{{ $borrow->borrowed_at }}</td>
                        <td>Non retourné</td>
                        <td>
                            <form method="POST" action="{{ route('borrow.return', $borrow->id) }}">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="return-btn">Retourner</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-gray-600 py-4">
                            Aucun livre emprunté actuellement
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</main>



</body>
</html>
