@props(['data'])

<div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
    <div class="flex items-center justify-between">
        <div class="text-sm text-gray-700">
            Menampilkan <span class="font-medium">{{ $data->firstItem() }}</span> sampai
            <span class="font-medium">{{ $data->lastItem() }}</span> dari
            <span class="font-medium">{{ $data->total() }}</span> hasil
        </div>

        {{-- Tombol Pagination --}}
        <div class="flex space-x-2">
            {{-- Tombol Sebelumnya --}}
            @if ($data->onFirstPage())
                <button class="px-3 py-1 text-sm border border-gray-300 rounded-md hover:bg-gray-50 disabled:opacity-50"
                    disabled>
                    Sebelumnya
                </button>
            @else
                <a href="{{ $data->previousPageUrl() }}"
                    class="px-3 py-1 text-sm border border-gray-300 rounded-md hover:bg-gray-50">
                    Sebelumnya
                </a>
            @endif

            {{-- Nomor Halaman --}}
            @for ($i = 1; $i <= $data->lastPage(); $i++)
                @if ($i == $data->currentPage())
                    <button
                        class="px-3 py-1 text-sm bg-blue-600 text-white rounded-md hover:bg-blue-700">{{ $i }}</button>
                @else
                    <a href="{{ $data->url($i) }}"
                        class="px-3 py-1 text-sm border border-gray-300 rounded-md hover:bg-gray-50">{{ $i }}</a>
                @endif
            @endfor

            {{-- Tombol Selanjutnya --}}
            @if ($data->hasMorePages())
                <a href="{{ $data->nextPageUrl() }}"
                    class="px-3 py-1 text-sm border border-gray-300 rounded-md hover:bg-gray-50">
                    Selanjutnya
                </a>
            @else
                <button class="px-3 py-1 text-sm border border-gray-300 rounded-md hover:bg-gray-50 disabled:opacity-50"
                    disabled>
                    Selanjutnya
                </button>
            @endif
        </div>
    </div>
</div>
