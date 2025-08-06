<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

    <style>
        .fade-in {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.8s ease-out forwards;
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-out {
            animation: fadeOut 1s ease-in-out forwards;
        }

        @keyframes fadeOut {
            from {
                opacity: 1;
                transform: scale(1);
            }

            to {
                opacity: 0;
                transform: scale(0.95);
            }
        }
    </style>

    <title>Login</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-white dark:bg-white relative overflow-hidden">
    <div class="fade-in">

        <!-- background foto gereja blur -->
        <div class="fixed inset-0 flex justify-center items-center z-0">
            <img src="{{ asset('images/GEREJA.jpg') }}" alt="Background Gereja"
                style="filter: blur(5px) brightness(70%);" class="w-full h-full object-cover" alt="Background Gereja" />
        </div>

        <!-- konten -->
        <div class="min-h-screen flex flex-col justify-center items-center pt-32 sm:pt-0 z-10 relative">
            <div
                class="w-full sm:max-w-md mt-6 px-6 py-4 bg-transparent shadow-md overflow-hidden sm:rounded-lg relative">

                <!-- logo kecil di dalam form -->
                <div class="flex justify-center mb-4">
                    <img src="{{ asset('images/LOGO_GKE.png') }}" class="w-16 h-16" alt="Logo GKE Eppata" />
                </div>

                {{ $slot }}
            </div>
        </div>
    </div>
</body>


</html>
