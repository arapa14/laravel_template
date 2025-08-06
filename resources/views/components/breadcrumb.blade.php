@php
    $routeName = Route::currentRouteName();

    $routes = [
        'dashboard' => [['label' => 'Home']],
        'dataSiswa' => [['label' => 'Home', 'url' => route('dashboard')], ['label' => 'Data Siswa']],
        'dataKelas' => [['label' => 'Home', 'url' => route('dashboard')], ['label' => 'Data Kelas']],
        'dataNilai' => [['label' => 'Home', 'url' => route('dashboard')], ['label' => 'Data Nilai']],
        'dataLaporan' => [['label' => 'Home', 'url' => route('dashboard')], ['label' => 'Data Laporan']],
    ];

    $items = $routes[$routeName] ?? [['label' => 'Home']];
@endphp

<nav class="mb-6 text-sm text-gray-600">
    <ol class="flex space-x-2">
        @foreach ($items as $index => $item)
            <li>
                @if ($index < count($items) - 1 && isset($item['url']))
                    <a href="{{ $item['url'] }}"
                        class="hover:text-blue-600 transition-colors duration-200">{{ $item['label'] }}</a>
                @else
                    <span class="text-gray-800 font-medium">{{ $item['label'] }}</span>
                @endif
            </li>
            @if ($index < count($items) - 1)
                <li><span class="mx-2">/</span></li>
            @endif
        @endforeach
    </ol>
</nav>
