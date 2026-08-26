<?php

namespace App\Http\Controllers;

use App\Http\Requests\SearchRequest;
use App\Models\Penjualan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    public function index(SearchRequest $request)
    {
        $user = Auth::user();
        $keyword = $request->input('search');

        $penjualans = Penjualan::query()
            ->with('user')
            ->when(optional($user->role)->name === 'kasir', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->when($keyword, function ($query) use ($keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->whereHas('user', function ($u) use ($keyword) {
                        $u->where('name', 'like', '%' . $keyword . '%');
                    })
                        ->orWhere('metode_pembayaran', 'like', '%' . $keyword . '%')
                        ->orWhere('status', 'like', '%' . $keyword . '%');
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('penjualan.index', compact('penjualans'));
    }

    public function create(SearchRequest $request)
    {
        $keyword = $request->input('search');

        // Ambil daftar produk untuk katalog POS
        $produks = Produk::when($keyword, function ($query) use ($keyword) {
            $query->where('nama', 'like', '%' . $keyword . '%');
        })
            ->orderBy('nama')
            ->get();

        return view('penjualan.create', compact('produks'));
    }

    public function store(Request $request)
    {
        // Mengakomodasi jika form mengirim 'metode_pembayaran' atau 'payment_method'
        $metode = $request->input('metode_pembayaran') ?? $request->input('payment_method');
        $request->merge(['metode_pembayaran' => $metode]);

        $request->validate([
            'metode_pembayaran' => 'required|in:CASH,QRIS,TRANSFER',
            'cart_data'         => 'required|json',
        ], [
            'metode_pembayaran.required' => 'Pilih metode pembayaran terlebih dahulu.',
            'metode_pembayaran.in'       => 'Metode pembayaran tidak valid.',
            'cart_data.required'         => 'Keranjang masih kosong.',
        ]);

        $cart = json_decode($request->cart_data, true);

        if (empty($cart)) {
            return back()->with('error', 'Keranjang masih kosong!');
        }

        DB::beginTransaction();
        try {
            // Hitung total harga transaksi
            $total = 0;
            foreach ($cart as $item) {
                $produk = Produk::find($item['id']);
                $hargaSatuan = $produk ? $produk->harga_jual : ($item['harga'] ?? 0);
                $total += $hargaSatuan * $item['qty'];
            }

            // 1. Buat record penjualan
            $penjualan = Penjualan::create([
                'user_id'          => Auth::id(),
                'total_pembayaran'  => $total,
                'metode_pembayaran' => $request->metode_pembayaran,
                'status'            => 'COMPLETED',
            ]);

            // 2. Simpan item & kurangi stok
            foreach ($cart as $item) {
                $produk = Produk::find($item['id']);

                if ($produk) {
                    if ($produk->stok < $item['qty']) {
                        throw new \Exception("Stok untuk produk '{$produk->nama}' tidak mencukupi.");
                    }

                    // Kurangi Stok Produk
                    $produk->decrement('stok', $item['qty']);
                    $hargaSatuan = $produk->harga_jual;
                } else {
                    $hargaSatuan = $item['harga'] ?? 0;
                }

                // Simpan Relasi Detail Transaksi (PERBAIKAN NAMA KOLOM HARGA SATUAN)
                $penjualan->itemPenjualan()->create([
                    'produk_id'    => $item['id'],
                    'kuantitas'    => $item['qty'],
                    'harga_satuan' => $hargaSatuan, // <-- PERBAIKAN: Dari 'harga' menjadi 'harga_satuan'
                    'subtotal'     => $hargaSatuan * $item['qty'],
                ]);
            }

            DB::commit();

            return redirect()
                ->route('penjualan.index')
                ->with('success', 'Transaksi berhasil diselesaikan!');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Gagal memproses transaksi: ' . $e->getMessage());
        }
    }

    public function destroy(Penjualan $penjualan)
    {
        $this->authorize('delete', $penjualan);

        DB::transaction(function () use ($penjualan) {
            foreach ($penjualan->itemPenjualan as $item) {
                // Kembalikan stok produk
                if ($item->produk) {
                    $item->produk->increment('stok', $item->kuantitas);
                }
            }

            $penjualan->itemPenjualan()->delete();
            $penjualan->delete();
        });

        return redirect()
            ->route('penjualan.index')
            ->with('success', 'Transaksi berhasil dibatalkan');
    }

    public function show($id)
    {
        $penjualan = Penjualan::with(['itemPenjualan.produk', 'user'])->findOrFail($id);

        return view('penjualan.show', compact('penjualan'));
    }
}