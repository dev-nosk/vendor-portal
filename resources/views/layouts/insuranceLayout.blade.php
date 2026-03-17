<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Google Form Sample</title>
    
    <!-- Tailwind CSS (CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 text-gray-900">

    <!-- Navbar (optional) -->
    <nav class="bg-[#023162] text-white p-4">
        <div class="flex items-center">
            <img src="{{ asset('images/pbb_logo3.png') }}" alt="Logo" class="h-10 w-auto">
        </div>
    </nav>

    <!-- Main Content -->
    <main class="py-8">
        <div class="max-w-6xl mx-auto px-4">
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-gray-300 py-2 mt-10">
        <div class="max-w-6xl mx-auto text-center">
            © {{ date('Y') }} Philippine Business Bank. All rights reserved.
        </div>
    </footer>

</body>
</html>
