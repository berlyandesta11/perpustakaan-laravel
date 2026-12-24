<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Katalog Buku</h2>
    </x-slot>

    <div class="py-8 max-w-6xl mx-auto px-4">
        @if(session('ok'))
            <div class="mb-4 p-3 bg-green-100 rounded">{{ session('ok') }}</div>
        @endif
        @if(session('err'))
            <div class="mb-4 p-3 bg-red-100 rounded">{{ session('err') }}</div>
        @endif

        <form class="mb-6 flex gap-2">
            <input name="q" value="{{ request('q') }}" placeholder="Cari judul atau penulis"
                   class="border rounded px-3 py-2 w-64">
            <button class="bg-indigo-600 text-white px-4 py-2 rounded">Cari</button>
        </form>

        <div class="grid md:grid-cols-3 gap-4">
            @forelse($books as $b)
                <div class="bg-white p-4 rounded shadow">
                    <h3 class="font-bold">{{ $b->judul }}</h3>
                    <p class="text-sm text-gray-600">{{ $b->penulis }} · {{ $b->penerbit }} {{ $b->tahun }}</p>
                    <p class="text-sm mt-1">Stok: {{ $b->stok }}</p>
                    <form method="POST" action="{{ route('pinjam', $b) }}" class="mt-3">
                        @csrf
                        <button class="bg-indigo-600 text-white px-3 py-1 rounded disabled:opacity-50"
                                @disabled($b->stok < 1)>Pinjam</button>
                    </form>
                </div>
            @empty
                <p>Buku tidak ditemukan.</p>
            @endforelse
        </div>

        <div class="mt-6">{{ $books->links() }}</div>
    </div>
</x-app-layout>