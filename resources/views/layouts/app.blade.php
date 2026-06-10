<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Sistema de Gestión Estudiantil</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Instrument Sans', sans-serif;
        }
    </style>
</head>
<body class="bg-[#FDFDFC] text-[#1B1B18] antialiased min-h-screen">

    <nav class="bg-white border-b border-[#e3e3e0] sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="{{ route('estudiantes.index') }}" class="flex items-center gap-2 group">
                    <div class="bg-[#1b1b18] text-white p-1.5 rounded-lg group-hover:bg-red-500 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                        </svg>
                    </div>
                    <span class="font-semibold text-lg tracking-tight">Estudiantes<span class="text-red-500">Pro</span></span>
                </a>
            </div>

            <div class="flex items-center gap-6">
                <a href="{{ route('estudiantes.index') }}" class="text-sm font-medium hover:text-red-500 transition">Listado</a>
                <a href="{{ route('estudiantes.create') }}" class="bg-[#1b1b18] text-white px-4 py-2 rounded-full text-sm font-medium hover:bg-black transition-all shadow-sm">
                    + Nuevo Registro
                </a>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-6 py-10">
        
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl flex items-center gap-3 animate-fade-in">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="text-sm font-medium">{{ session('success') }}</span>
            </div>
        @endif

        <div class="animate-in fade-in slide-in-from-bottom-4 duration-700">
            @yield('content')
        </div>

    </main>

    <footer class="border-t border-[#e3e3e0] py-8 mt-auto">
        <div class="max-w-6xl mx-auto px-6 text-center text-sm text-gray-500">
            <p>&copy; {{ date('Y') }} - Sistema de Gestión Escolar. Desarrollado en Laravel.</p>
        </div>
    </footer>

</body>
</html>