@props(['jumlah', 'aktif', 'tidakAktif', 'jumlahKelas', 'siswas'])

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Judul Halaman')</title>
    @vite('resources/css/app.css')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Alpine.js untuk responsivitas -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-gray-100" x-data="{ isOpen: false }">
    <div x-show="isOpen" class="fixed inset-0 bg-gray-900/50 z-40 lg:hidden" @click="isOpen = false" x-transition>
    </div>
    <div class="flex h-screen">
        <x-sidebar></x-sidebar>

        <div class="flex-1 overflow-auto">

            <!-- Main Content Area -->
            <x-header>{{ $title }}</x-header>
            <main class="p-6">
                <x-breadcrumb></x-breadcrumb>
                @yield('content')
            </main>
        </div>
    </div>
</body>

</html>
