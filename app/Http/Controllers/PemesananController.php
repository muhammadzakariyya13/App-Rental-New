<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\Properti;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PemesananController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    public function index()
    {
        $akun = Auth::user()->akun;
        $items = Pemesanan::with(['properti'])
            ->where('id_akun', $akun->id_akun)
            ->latest()
            ->paginate(10);

        return view('pemesanan.index', compact('items'));
    }

    public function create()
    {
        $properti = Properti::orderBy('nama')->get(['id_properti','nama']);
        return view('pemesanan.create', compact('properti'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_properti'        => ['required','exists:properti,id_properti'],
            'tanggal_pemesanan'  => ['required','date'],
            'lama_sewa'          => ['required','integer','min:1'],
            'status_pembayaran'  => ['required','in:belum_bayar,terbayar,gagal'],
            'metode_pembayaran'  => ['nullable','string','max:50'],
        ]);

        $akun = Auth::user()->akun;
        if (!$akun) {
            return back()->withErrors('Profil Akun belum terkait dengan user yang login.');
        }

        $pemesanan = Pemesanan::create([
            'id_akun'            => $akun->id_akun,
            'id_properti'        => $request->id_properti,
            'tanggal_pemesanan'  => $request->tanggal_pemesanan,
            'status_pembayaran'  => $request->status_pembayaran,
            'metode_pembayaran'  => $request->metode_pembayaran,
            'status_pemesanan'   => 'baru',
            'lama_sewa'          => $request->lama_sewa,
        ]);

        return redirect()->route('pemesanan.index')
            ->with('success', 'Pemesanan berhasil dibuat.');
    }

    public function show(Pemesanan $pemesanan)
    {
        $this->authorizeOwner($pemesanan);
        $pemesanan->load(['properti','akun']);
        return view('pemesanan.show', compact('pemesanan'));
    }

    public function edit(Pemesanan $pemesanan)
    {
        $this->authorizeOwner($pemesanan);
        $properti = Properti::orderBy('nama')->get(['id_properti','nama']);
        return view('pemesanan.edit', compact('pemesanan','properti'));
    }

    public function update(Request $request, Pemesanan $pemesanan)
    {
        $this->authorizeOwner($pemesanan);

        $request->validate([
            'id_properti'        => ['required','exists:properti,id_properti'],
            'tanggal_pemesanan'  => ['required','date'],
            'lama_sewa'          => ['required','integer','min:1'],
            'status_pembayaran'  => ['required','in:belum_bayar,terbayar,gagal'],
            'metode_pembayaran'  => ['nullable','string','max:50'],
            'status_pemesanan'   => ['required','in:baru,diproses,selesai,batal'],
        ]);

        $pemesanan->update($request->only([
            'id_properti','tanggal_pemesanan','lama_sewa',
            'status_pembayaran','metode_pembayaran','status_pemesanan'
        ]));

        return redirect()->route('pemesanan.index')->with('success','Pemesanan diperbarui.');
    }

    public function destroy(Pemesanan $pemesanan)
    {
        $this->authorizeOwner($pemesanan);
        $pemesanan->delete();
        return back()->with('success','Pemesanan dihapus.');
    }

    private function authorizeOwner(Pemesanan $p)
    {
        $akun = Auth::user()->akun;
        abort_unless($akun && $p->id_akun === $akun->id_akun, 403);
    }
}
