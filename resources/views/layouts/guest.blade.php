<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
    
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
body, html {
    margin: 0;
    padding: 0;
    height: 100%;
    overflow: hidden;
}

/* Main animated gradient background - Mesh Style */
.animated-gradient-bg {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: 
        radial-gradient(at 27% 37%, #003d66 0px, transparent 50%),
        radial-gradient(at 97% 21%, #0066cc 0px, transparent 50%),
        radial-gradient(at 52% 99%, #001f40 0px, transparent 50%),
        radial-gradient(at 10% 29%, #004080 0px, transparent 50%),
        radial-gradient(at 90% 77%, #001a33 0px, transparent 50%),
        radial-gradient(at 33% 50%, #000d1a 0px, transparent 50%);
    background-size: 400% 400%;
    animation: meshFloat 15s ease-in-out infinite;
    z-index: -1;
}

/* Alternative version with more dramatic movement */
.animated-gradient-bg-alt {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(
        -45deg,
        #0d1b2a,
        #1b263b,
        #415a77,
        #778da9,
        #415a77,
        #1b263b
    );
    background-size: 600% 600%;
    animation: gradientWave 25s ease-in-out infinite;
    z-index: -1;
}

/* Keyframe animations */
@keyframes meshFloat {
    0%, 100% { 
        background-position: 0% 0%, 100% 0%, 50% 100%, 0% 50%, 100% 50%, 50% 0%; 
    }
    20% { 
        background-position: 20% 30%, 80% 20%, 30% 80%, 10% 40%, 90% 60%, 40% 10%; 
    }
    40% { 
        background-position: 40% 60%, 60% 40%, 70% 60%, 30% 70%, 70% 30%, 60% 40%; 
    }
    60% { 
        background-position: 60% 90%, 40% 60%, 90% 40%, 50% 90%, 50% 10%, 80% 70%; 
    }
    80% { 
        background-position: 80% 20%, 20% 80%, 10% 20%, 70% 10%, 30% 90%, 20% 30%; 
    }
}

@keyframes gradientWave {
    0% {
        background-position: 0% 0%;
    }
    33% {
        background-position: 100% 50%;
    }
    66% {
        background-position: 0% 100%;
    }
    100% {
        background-position: 0% 0%;
    }
}

    </style>

    </head>

    <body class="text-dark position-relative min-vh-100 overflow-hidden" style="font-family: 'Figtree', sans-serif;">
   <!-- Animated gradient background -->
    <div id="gradientBg" class="animated-gradient-bg"></div>
        <!-- Page Content -->
        <div class="d-flex flex-column justify-content-center align-items-center min-vh-100" style="background-color: rgba(0, 0, 0, 0.5);">
            <div class="w-100 mt-4 p-4 bg-white bg-opacity-90 rounded shadow" style="max-width: 500px;">
                {{ $slot }}
            </div>
        </div>

        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
