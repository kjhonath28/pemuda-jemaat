<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <title>GKE Eppata</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
</head>

<body
    class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] flex p-6 lg:p-8 items-center lg:justify-center min-h-screen flex-col">
    <div class="fade-in animate__animated animate__fadeIn animate__delay-1s">

        <!-- Konten Utama -->
        <main class="flex max-w-[335px] w-full flex-col-reverse lg:max-w-4xl lg:flex-row">
            <div
                class="text-[13px] leading-[20px] flex-1 p-6 pb-12 lg:p-20 bg-white dark:bg-[#161615] dark:text-[#EDEDEC] shadow rounded-bl-lg rounded-br-lg lg:rounded-tl-lg lg:rounded-br-none">
                <h1 class="mb-1 font-medium text-xl">Selamat Datang di</h1>
                <h2 class="mb-2 font-bold text-2xl text-[#f53003] dark:text-[#FF4433]">Gereja Kalimantan Evangelis
                    Eppata
                </h2>
                <p class="mb-4 text-[#706f6c] dark:text-[#A1A09A]">
                    Situs informasi resmi GKE Eppata Banjarmasin.<br>Kami hadir untuk melayani dan membangun iman jemaat
                    melalui sistem digital yang lebih baik.
                </p>

                <ul class="flex flex-col mb-4 lg:mb-6">
                    <li class="flex items-start gap-3 py-2">
                        <span class="text-green-600 font-semibold">✓</span>
                        <span>Informasi Kegiatan dan Jadwal Ibadah</span>
                    </li>
                    <li class="flex items-start gap-3 py-2">
                        <span class="text-green-600 font-semibold">✓</span>
                        <span>Manajemen Pemuda dan Jemaat</span>
                    </li>
                    <li class="flex items-start gap-3 py-2">
                        <span class="text-green-600 font-semibold">✓</span>
                        <span>Laporan Keuangan dan Layanan Gereja</span>
                    </li>
                </ul>

                <div class="flex flex-col gap-4 w-full max-w-xs">
                    <a href="{{ route('login') }}"
                        class="px-4 py-2 bg-[#1b1b18] text-white rounded-sm hover:bg-black text-sm text-center">
                        Masuk Sekarang
                    </a>
                    <a href="{{ route('register') }}"
                        class="px-4 py-2 border border-black rounded-sm hover:bg-gray-100 text-sm text-center">
                        Daftar
                    </a>
                </div>
            </div>

            <div
                class="bg-[#fff2f2] dark:bg-[#1D0002] relative lg:-ml-px -mb-px lg:mb-0 rounded-t-lg lg:rounded-t-none lg:rounded-r-lg aspect-[335/376] lg:aspect-auto w-full lg:w-[438px] shrink-0 overflow-hidden flex items-center justify-center">
                <img src="{{ asset('images/LOGO_GKE.png') }}" alt="Logo GKE Eppata" class="w-40 h-auto" />
            </div>
    </div>

    </main>
</body>

</html>
