<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Daftar Pemesanan</h2>
    </x-slot>

    <div class="py-6 max-w-6xl mx-auto px-4">
        <div class="flex items-center justify-between">
            <a href="{{ route('pemesanan.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                Buat Pemesanan
            </a>

            <form method="GET" action="{{ route('pemesanan.index') }}" class="hidden sm:block">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari…" class="border rounded-md px-3 py-2">
            </form>
        </div>

        @if (session('success'))
            <div class="mt-3 p-3 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
        @endif

        <div class="mt-4 bg-white shadow-sm rounded-lg overflow-hidden">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 text-left">Properti</th>
                        <th class="px-4 py-3 text-center">Tgl Pesan</th>
                        <th class="px-4 py-3 text-center">Lama</th>
                        <th class="px-4 py-3 text-center">Pembayaran</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                @forelse ($items as $row)
                    <tr>
                        <td class="px-4 py-3">{{ $row->properti->nama ?? '-' }}</td>
                        <td class="px-4 py-3 text-center">{{ $row->tanggal_pemesanan->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-center">{{ $row->lama_sewa }} hari</td>
                        <td class="px-4 py-3 text-center capitalize">{{ str_replace('_',' ',$row->status_pembayaran) }}</td>
                        <td class="px-4 py-3 text-center capitalize">{{ $row->status_pemesanan }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-3">
                                <a class="text-indigo-600 hover:underline" href="{{ route('pemesanan.edit',$row) }}">Edit</a>
                                <form action="{{ route('pemesanan.destroy',$row) }}" method="POST"
                                      onsubmit="return confirm('Hapus pemesanan ini?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td class="px-4 py-6 text-center text-gray-500" colspan="6">Belum ada pemesanan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $items->withQueryString()->links() }}
        </div>
    </div>
</x-app-layout>
