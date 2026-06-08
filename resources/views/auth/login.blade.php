<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background: linear-gradient(135deg, #5f9cff, #8b5cf6, #6dd5ed);
            background-size: 300% 300%;
            animation: gradientMove 12s ease infinite;
            font-family: 'Segoe UI', sans-serif;
        }

        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .card {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(18px);
            border-radius: 22px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.25);
        }

        .input {
            transition: all 0.3s ease;
        }

        .input:focus {
            transform: scale(1.02);
            box-shadow: 0 0 8px rgba(0,0,0,0.2);
            outline: none;
        }

        .btn {
            background: linear-gradient(to right, #2563eb, #7c3aed);
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.3);
        }

        .logo {
            filter: drop-shadow(0 12px 25px rgba(0,0,0,0.4));
        }
    </style>
</head>

<body class="flex items-center justify-center h-screen">

<div class="card p-10 w-[400px] text-white">

    <!-- LOGO -->
    <div class="text-center mb-8">
        <img src="{{ asset('rem.png') }}"
             class="logo w-55 mx-auto mb-4">
        <h2 class="text-3xl font-bold tracking-wide">Admin Login</h2>
    </div>

    <!-- ERROR -->
    @if(session('error'))
        <div class="bg-red-500 text-white p-2 mb-4 rounded text-center">
            {{ session('error') }}
        </div>
    @endif

    <!-- FORM -->
    <form method="POST" action="{{ route('login.post') }}">
        @csrf

        <input type="email" name="email" placeholder="📧 Email"
            class="input w-full mb-4 p-3 rounded-lg text-black" required>

        <input type="password" name="password" placeholder="🔒 Password"
            class="input w-full mb-6 p-3 rounded-lg text-black" required>

        <button class="btn w-full text-white p-3 rounded-lg font-semibold text-lg">
            Login
        </button>
    </form>

</div>

</body>
</html>
