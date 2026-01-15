<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100">
    <div class="min-h-screen">
        {{-- Navbar (opsional) --}}
        <nav class="bg-white shadow p-4">
            <span class="font-semibold">Dashboard</span>

            <form method="POST" action="{{ route('logout') }}" class="inline float-right">
                @csrf
                <button class="text-red-500">Logout</button>
            </form>
        </nav>

        {{-- Page Content --}}
        <main class="p-6">
            {{ $slot }}
        </main>
    </div>
</body>
</html>
