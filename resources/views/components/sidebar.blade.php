<!-- Sidebar Desktop -->
<div class="hidden lg:block lg:relative w-64">
    <div class="bg-gray-900 text-white h-full p-4 relative">
        <div class="flex items-center mb-8">
            <i class="fas fa-graduation-cap text-2xl mr-3 flex-shrink-0"></i>
            <h2 class="text-xl font-bold">SMK KEREN</h2>
        </div>

        <nav class="space-y-2">
            <x-nav-link href="/" :active="request()->is('/')">
                <i
                    class="fas fa-tachometer-alt text-lg flex-shrink-0 group-hover:scale-110 transition-transform duration-200"></i>
                <span class="ml-3">Dashboard</span>
            </x-nav-link>

            <x-nav-link href="/datasiswa" :active="request()->is('datasiswa')">
                <i
                    class="fas fa-users text-lg flex-shrink-0 group-hover:scale-110 transition-transform duration-200"></i>
                <span class="ml-3">Data Siswa</span>
            </x-nav-link>

            <x-nav-link href="/kelas" :active="request()->is('kelas')">
                <i
                    class="fas fa-chalkboard text-lg flex-shrink-0 group-hover:scale-110 transition-transform duration-200"></i>
                <span class="ml-3">Kelas</span>
            </x-nav-link>

            <x-nav-link href="/nilai" :active="request()->is('nilai')">
                <i
                    class="fas fa-chart-line text-lg flex-shrink-0 group-hover:scale-110 transition-transform duration-200"></i>
                <span class="ml-3">Nilai</span>
            </x-nav-link>

            <x-nav-link href="/laporan" :active="request()->is('laporan')">
                <i
                    class="fas fa-file-alt text-lg flex-shrink-0 group-hover:scale-110 transition-transform duration-200"></i>
                <span class="ml-3">Laporan</span>
            </x-nav-link>
        </nav>

        <div class="absolute bottom-4 left-4 right-4">
            <div class="flex items-center p-3 bg-gray-800 rounded-lg">
                <img src="https://via.placeholder.com/40" alt="Profile" class="w-10 h-10 rounded-full flex-shrink-0">
                <div class="ml-3">
                    <p class="text-sm font-medium">Admin User</p>
                    <p class="text-xs text-gray-400">Administrator</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Sidebar Mobile -->
<div x-show="isOpen" x-transition:enter="transition-transform ease-out duration-300"
    x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
    x-transition:leave="transition-transform ease-in duration-300" x-transition:leave-start="translate-x-0"
    x-transition:leave-end="-translate-x-full"
    class="lg:hidden fixed inset-y-0 left-0 w-64 z-50 transform bg-gray-900 text-white p-4"
    style="will-change: transform;">
    <div class="flex items-center mb-8">
        <i class="fas fa-graduation-cap text-2xl mr-3 flex-shrink-0"></i>
        <h2 class="text-xl font-bold">SMK KEREN</h2>
    </div>

    <nav class="space-y-2">
        <x-nav-link href="/" :active="request()->is('/')">
            <i
                class="fas fa-tachometer-alt text-lg flex-shrink-0 group-hover:scale-110 transition-transform duration-200"></i>
            <span class="ml-3">Dashboard</span>
        </x-nav-link>

        <x-nav-link href="/datasiswa" :active="request()->is('datasiswa')">
            <i class="fas fa-users text-lg flex-shrink-0 group-hover:scale-110 transition-transform duration-200"></i>
            <span class="ml-3">Data Siswa</span>
        </x-nav-link>

        <x-nav-link href="/kelas" :active="request()->is('kelas')">
            <i
                class="fas fa-chalkboard text-lg flex-shrink-0 group-hover:scale-110 transition-transform duration-200"></i>
            <span class="ml-3">Kelas</span>
        </x-nav-link>

        <x-nav-link href="/nilai" :active="request()->is('nilai')">
            <i
                class="fas fa-chart-line text-lg flex-shrink-0 group-hover:scale-110 transition-transform duration-200"></i>
            <span class="ml-3">Nilai</span>
        </x-nav-link>

        <x-nav-link href="/laporan" :active="request()->is('laporan')">
            <i
                class="fas fa-file-alt text-lg flex-shrink-0 group-hover:scale-110 transition-transform duration-200"></i>
            <span class="ml-3">Laporan</span>
        </x-nav-link>
    </nav>

    <div class="absolute bottom-4 left-4 right-4">
        <div class="flex items-center p-3 bg-gray-800 rounded-lg">
            <img src="https://via.placeholder.com/40" alt="Profile" class="w-10 h-10 rounded-full flex-shrink-0">
            <div class="ml-3">
                <p class="text-sm font-medium">Admin User</p>
                <p class="text-xs text-gray-400">Administrator</p>
            </div>
        </div>
    </div>
</div>
