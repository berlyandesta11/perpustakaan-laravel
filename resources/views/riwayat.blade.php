<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Riwayat Peminjaman</h2>
    </x-slot>

    <div class="py-8 max-w-6xl mx-auto px-4">
        @if(session('ok'))
            <div class="mb-4 p-3 bg-green-100 rounded">{{ session('ok') }}</div>
        @endif

        <table class="w-full bg-white rounded shadow text-sm">
            <thead class="bg-gray-100 text-left">
                <tr>
                    <th class="p-2">Buku</th>
                    <th>Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Kembali</th>
                    <th>Denda</th>
                </tr>
            </thead>
            <tbody>
                @foreach($loans as $l)
                    <tr class="border-t">
                        <td class="p-2">{{ $l->book->judul }}</td>
                        <td>{{ $l->tgl_pinjam->format('d/m/Y') }}</td>
                        <td>{{ $l->jatuh_tempo->format('d/m/Y') }}</td>
                        <td>{{ $l->tgl_kembali ? $l->tgl_kembali->format('d/m/Y') : 'Belum' }}</td>
                        <td>Rp {{ number_format($l->denda, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>