<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelola Buku</h2>
    </x-slot>

    <div class="py-8 max-w-6xl mx-auto px-4">
        @if(session('ok'))
            <div class="mb-4 p-3 bg-green-100 rounded">{{ session('ok') }}</div>
        @endif

        <a href="{{ route('admin.books.create') }}"
           class="bg-indigo-600 text-white px-4 py-2 rounded inline-block mb-4">+ Tambah Buku</a>

        <table class="w-full bg-white rounded shadow text-sm">
            <thead class="bg-gray-100 text-left">
                <tr>
                    <th class="p-2">Judul</th>
                    <th>Penulis</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($books as $b)
                    <tr class="border-t">
                        <td class="p-2">{{ $b->judul }}</td>
                        <td>{{ $b->penulis }}</td>
                        <td>{{ $b->tahun }}</td>
                        <td>{{ $b->stok }}</td>
                        <td class="flex gap-3 p-2">
                            <a href="{{ route('admin.books.edit', $b) }}" class="text-blue-600">Edit</a>
                            <form method="POST" action="{{ route('admin.books.destroy', $b) }}"
                                  onsubmit="return confirm('Hapus buku ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">{{ $books->links() }}</div>
    </div>
</x-app-layout>