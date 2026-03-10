<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Habit Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-700 text-gray-100 font-sans min-h-screen">
    <header class="bg-gray-800 shadow p-4 mb-4">
        <h1 class="text-3xl font-bold text-green-400">Habit Tracker</h1>
    </header>

    <main class="container mx-auto p-4">
        @yield('content')
    </main>
</body>
</html>