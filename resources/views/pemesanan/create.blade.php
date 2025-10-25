<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Buat Pemesanan</h2>
    </x-slot>

    <div class="py-6 max-w-xl mx-auto px-4">
        <form action="{{ route('pemesanan.store') }}" method="POST" class="bg-white shadow-sm rounded-lg p-6 space-y-4">
            @csrf

            <div>
                <x-input-label value="Properti" />
                <select name="id_properti" class="mt-1 block w-full border rounded-md px-3 py-2" required>
                    <option value="" disabled selected>Pilih properti…</option>
                    @foreach($properti as $p)
                        <option value="{{ $p->id_properti }}" @selected(old('id_properti')==$p->id_properti)>{{ $p->nama }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('id_properti')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="tanggal_pemesanan" value="Tanggal Pemesanan" />
                <x-text-input id="tanggal_pemesanan" type="date" name="tanggal_pemesanan" class="mt-1 block w-full"
                              :value="old('tanggal_pemesanan')" required />
                <x-input-error :messages="$errors->get('tanggal_pemesanan')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="lama_sewa" value="Lama Sewa (hari)" />
                <x-text-input id="lama_sewa" type="number" min="1" name="lama_sewa" class="mt-1 block w-full"
                              :value="old('lama_sewa',1)" required />
                <x-input-error :messages="$errors->get('lama_sewa')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="status_pembayaran" value="Status Pembayaran" />
                <select id="status_pembayaran" name="status_pembayaran" class="mt-1 block w-full border rounded-md px-3 py-2" required>
                    @foreach(['belum_bayar','terbayar','gagal'] as $opt)
                        <option value="{{ $opt }}" @selected(old('status_pembayaran')==$opt)>{{ ucwords(str_replace('_',' ',$opt)) }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('status_pembayaran')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="metode_pembayaran" value="Metode Pembayaran" />
                <x-text-input id="metode_pembayaran" type="text" name="metode_pembayaran" class="mt-1 block w-full"
                              :value="old('metode_pembayaran')" placeholder="Transfer, Tunai, E-Wallet, dll." />
                <x-input-error :messages="$errors->get('metode_pembayaran')" class="mt-2" />
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('pemesanan.index') }}" class="px-4 py-2 bg-gray-200 rounded-md">Batal</a>
                <x-primary-button>Simpan</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>