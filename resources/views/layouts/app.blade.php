<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AeroSV - Aerolíneas de El Salvador</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-gray-800 font-sans antialiased">
    <nav class="bg-blue-700 shadow-md py-4 mb-8">
        <div class="max-w-5xl mx-auto px-4 flex justify-between items-center">
            <a href="{{ route('vuelos.index') }}" class="text-2xl font-bold tracking-tight text-white flex items-center gap-2">
                <span>✈️</span> AeroSV <span class="text-sm font-normal text-blue-200">El Salvador</span>
            </a>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-4 pb-10">
        @yield('content')
    </main>
</body>
</html>