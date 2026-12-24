<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $book->exists ? 'Edit' : 'Tambah' }} Buku
        </h2>
    </x-slot>

    <div class="py-8 max-w-xl mx-auto px-4">
        @if($errors->any())
            <div class="mb-4 p-3 bg-red-100 rounded">
                @foreach($errors->all() as $e)
                    <div>{{ $e }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" class="bg-white p-6 rounded shadow space-y-3"
              action="{{ $book->exists ? route('admin.books.update', $book) : route('admin.books.store') }}">
            @csrf
            @if($book->exists)
                @method('PUT')
            @endif

            <input name="judul" value="{{ old('judul', $book->judul) }}" placeholder="Judul"
                   class="border rounded w-full px-3 py-2">
            <input name="penulis" value="{{ old('penulis', $book->penulis) }}" placeholder="Penulis"
                   class="border rounded w-full px-3 py-2">
            <input name="penerbit" value="{{ old('penerbit', $book->penerbit) }}" placeholder="Penerbit"
                   class="border rounded w-full px-3 py-2">
            <input name="tahun" value="{{ old('tahun', $book->tahun) }}" placeholder="Tahun (4 digit)"
                   class="border rounded w-full px-3 py-2">
            <input name="stok" type="number" value="{{ old('stok', $book->stok ?? 1) }}" placeholder="Stok"
                   class="border rounded w-full px-3 py-2">

            <button class="bg-indigo-600 text-white px-4 py-2 rounded">Simpan</button>
        </form>
    </div>
</x-app-layout>