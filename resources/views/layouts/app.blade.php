<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Aula Inteligente')</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        /* Fondo de toda la aplicación (Marrón Oscuro - Chocolate) */
        body, .min-h-screen {
            background-color: #3E2723 !important; /* Marrón más oscuro */
            color: #EFEBE9; /* Letras color crema/blanco */
            font-family: 'figtree', sans-serif;
        }

        /* Barra de navegación de Breeze (Tono marrón café) */
        nav.bg-white.shadow {
            background-color: #4E342E !important; /* Tono café */
            border-bottom: 1px solid #5D4037 !important; 
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2) !important;
        }
        
        /* Texto de los enlaces de la barra de navegación (Crema) */
        .text-gray-500 { color: #D7CCC8 !important; }
        .text-gray-900 { color: #FFFFFF !important; }
        .border-indigo-400 { border-color: #FFFFFF !important; }

        /* Dropdown (Usuario) */
        button[aria-expanded] { color: #FFFFFF !important; }
        .bg-white.ring-black {
            background-color: #4E342E !important; /* Fondo del dropdown café */
            border: 1px solid #5D4037;
        }
        .text-gray-700 { color: #EFEBE9 !important; }
        .text-gray-700:hover { background-color: #5D4037 !important; }

        /* Header (si existe) */
        header.bg-white.shadow {
            background-color: #3E2723 !important; /* Mismo fondo que el body */
            box-shadow: none !important;
        }
        header h2 {
            color: #FFFFFF !important; /* Título del header (ej. "Dashboard") en blanco */
        }

        /* Alertas de Bootstrap (para que no desentonen) */
        .alert-success { background-color: #198754; color: white; border-color: #198754; }
        .alert-danger { background-color: #dc3545; color: white; border-color: #dc3545; }
        
    </style>
    
</head>

<body class="font-sans antialiased">
    
    <div class="min-h-screen">
        
        @include('layouts.navigation')

        @if (isset($header))
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endif

        <main>
            {{ $slot ?? '' }} 
            
            <div class="container-fluid py-4">
                <div class="row justify-content-center">
                    <div class="col-lg-10 col-xl-9">
                        
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <strong>¡Error!</strong>
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        
                        @yield('content')
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>