<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Edit Pemesanan</h2>
    </x-slot>

    <div class="py-6 max-w-xl mx-auto px-4">
        <form action="{{ route('pemesanan.update',$pemesanan) }}" method="POST" class="bg-white shadow-sm rounded-lg p-6 space-y-4">
            @csrf @method('PUT')

            <div>
                <x-input-label value="Properti" />
                <select name="id_properti" class="mt-1 block w-full border rounded-md px-3 py-2" required>
                    @foreach($properti as $p)
                        <option value="{{ $p->id_properti }}" @selected($pemesanan->id_properti==$p->id_properti)>{{ $p->nama }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('id_properti')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="tanggal_pemesanan" value="Tanggal Pemesanan" />
                <x-text-input id="tanggal_pemesanan" type="date" name="tanggal_pemesanan" class="mt-1 block w-full"
                              :value="$pemesanan->tanggal_pemesanan?->format('Y-m-d')" required />
                <x-input-error :messages="$errors->get('tanggal_pemesanan')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="lama_sewa" value="Lama Sewa (hari)" />
                <x-text-input id="lama_sewa" type="number" min="1" name="lama_sewa" class="mt-1 block w-full"
                              :value="$pemesanan->lama_sewa" required />
                <x-input-error :messages="$errors->get('lama_sewa')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="status_pembayaran" value="Status Pembayaran" />
                <select id="status_pembayaran" name="status_pembayaran" class="mt-1 block w-full border rounded-md px-3 py-2" required>
                    @foreach(['belum_bayar','terbayar','gagal'] as $opt)
                        <option value="{{ $opt }}" @selected($pemesanan->status_pembayaran==$opt)>{{ ucwords(str_replace('_',' ',$opt)) }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('status_pembayaran')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="metode_pembayaran" value="Metode Pembayaran" />
                <x-text-input id="metode_pembayaran" type="text" name="metode_pembayaran" class="mt-1 block w-full"
                              :value="$pemesanan->metode_pembayaran" />
                <x-input-error :messages="$errors->get('metode_pembayaran')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="status_pemesanan" value="Status Pemesanan" />
                <select id="status_pemesanan" name="status_pemesanan" class="mt-1 block w-full border rounded-md px-3 py-2" required>
                    @foreach(['baru','diproses','selesai','batal'] as $opt)
                        <option value="{{ $opt }}" @selected($pemesanan->status_pemesanan==$opt)>{{ ucwords($opt) }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('status_pemesanan')" class="mt-2" />
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('pemesanan.index') }}" class="px-4 py-2 bg-gray-200 rounded-md">Batal</a>
                <x-primary-button>Update</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>