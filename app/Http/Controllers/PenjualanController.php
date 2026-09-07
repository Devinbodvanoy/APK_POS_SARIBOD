<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    /**
     * Menampilkan daftar penjualan
     */
    public function index(Request $request)
    {
        $query = Penjualan::with('user')->latest();

        // Fitur pencarian
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                    ->orWhere('metode_pembayaran', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $penjualans = $query
            ->paginate(5)
            ->withQueryString();

        return view('penjualan.index', compact('penjualans'));
    }

    /**
     * Menampilkan halaman tambah transaksi
     */
    public function create()
    {
        $produks = Produk::where('stok', '>', 0)
            ->orderBy('nama')
            ->get();

        return view('penjualan.create', compact('produks'));
    }

    /**
     * Menyimpan transaksi penjualan baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'metode_pembayaran' => [
                'required',
                'in:CASH,QRIS,TRANSFER',
            ],
            'cart_data' => [
                'required',
                'json',
            ],
        ]);

        $cart = json_decode($request->cart_data, true);

        // Pastikan keranjang tidak kosong
        if (!is_array($cart) || count($cart) === 0) {
            return back()
                ->withInput()
                ->with('error', 'Keranjang masih kosong.');
        }

        try {
            DB::transaction(function () use ($cart, $request) {

                $total = 0;
                $items = [];

                /*
                 * Cek semua produk di keranjang
                 */
                foreach ($cart as $item) {

                    if (!isset($item['id']) || !isset($item['qty'])) {
                        throw new \Exception(
                            'Data produk dalam keranjang tidak valid.'
                        );
                    }

                    $produk = Produk::find($item['id']);

                    if (!$produk) {
                        throw new \Exception(
                            'Produk tidak ditemukan.'
                        );
                    }

                    $qty = (int) $item['qty'];

                    if ($qty <= 0) {
                        throw new \Exception(
                            "Jumlah produk {$produk->nama} tidak valid."
                        );
                    }

                    // Cek stok
                    if ($produk->stok < $qty) {
                        throw new \Exception(
                            "Stok produk {$produk->nama} tidak mencukupi. " .
                            "Stok tersedia: {$produk->stok}."
                        );
                    }

                    /*
                     * Ambil harga produk dari database
                     */
                    $harga = $produk->harga_jual ?? $produk->harga ?? 0;

                    $subtotal = $harga * $qty;

                    $total += $subtotal;

                    $items[] = [
                        'produk_id' => $produk->id,
                        'kuantitas' => $qty,
                        'harga_satuan' => $harga,
                        'subtotal' => $subtotal,
                    ];
                }

                /*
                 * Simpan transaksi utama
                 */
                $penjualan = Penjualan::create([
                    'user_id' => auth()->id(),
                    'total_pembayaran' => $total,
                    'metode_pembayaran' => $request->metode_pembayaran,
                    'status' => 'COMPLETED',
                ]);

                /*
                 * Simpan detail transaksi
                 */
                foreach ($items as $item) {

                    $penjualan->itemPenjualan()->create([
                        'produk_id' => $item['produk_id'],
                        'kuantitas' => $item['kuantitas'],
                        'harga_satuan' => $item['harga_satuan'],
                        'subtotal' => $item['subtotal'],
                    ]);

                    /*
                     * Kurangi stok
                     */
                    Produk::where('id', $item['produk_id'])
                        ->decrement('stok', $item['kuantitas']);
                }
            });

            return redirect()
                ->route('penjualan.index')
                ->with(
                    'success',
                    'Transaksi berhasil diselesaikan.'
                );

        } catch (\Exception $e) {

            return back()
                ->withInput()
                ->with(
                    'error',
                    $e->getMessage()
                );
        }
    }

    /**
     * Menampilkan detail penjualan
     *
     * Semua status tetap bisa dilihat.
     */
    public function show(Penjualan $penjualan)
    {
        $penjualan->load([
            'user',
            'itemPenjualan.produk',
        ]);

        return view('penjualan.show', compact('penjualan'));
    }

    /**
     * Menampilkan halaman edit.
     *
     * Hanya transaksi OPEN yang boleh diedit.
     */
    public function edit(Penjualan $penjualan)
    {
        if ($penjualan->status !== 'OPEN') {
            return redirect()
                ->route('penjualan.index')
                ->with(
                    'error',
                    'Transaksi yang sudah selesai/dibatalkan tidak dapat diedit.'
                );
        }

        $penjualan->load([
            'user',
            'itemPenjualan.produk',
        ]);

        return view('penjualan.edit', compact('penjualan'));
    }

    /**
     * Memproses perubahan penjualan.
     *
     * Hanya transaksi OPEN yang boleh diperbarui.
     */
    public function update(Request $request, Penjualan $penjualan)
    {
        // COMPLETED dan CANCEL tidak boleh diubah
        if ($penjualan->status !== 'OPEN') {
            return redirect()
                ->route('penjualan.index')
                ->with(
                    'error',
                    'Transaksi yang sudah selesai/dibatalkan tidak dapat diedit.'
                );
        }

        $validated = $request->validate([
            'metode_pembayaran' => [
                'required',
                'in:CASH,QRIS,TRANSFER',
            ],

            'status' => [
                'required',
                'in:OPEN,COMPLETED,CANCEL',
            ],
        ]);

        $penjualan->update($validated);

        return redirect()
            ->route('penjualan.index')
            ->with(
                'success',
                'Transaksi penjualan berhasil diperbarui.'
            );
    }

    /**
     * Menghapus penjualan.
     *
     * Hanya transaksi OPEN yang boleh dihapus.
     */
    public function destroy(Penjualan $penjualan)
    {
        // COMPLETED dan CANCEL tidak boleh dihapus
        if ($penjualan->status !== 'OPEN') {
            return redirect()
                ->route('penjualan.index')
                ->with(
                    'error',
                    'Transaksi yang sudah selesai/dibatalkan tidak dapat dihapus.'
                );
        }

        DB::transaction(function () use ($penjualan) {

            // Hapus item terlebih dahulu
            $penjualan->itemPenjualan()->delete();

            // Kemudian hapus transaksi
            $penjualan->delete();
        });

        return redirect()
            ->route('penjualan.index')
            ->with(
                'success',
                'Transaksi penjualan berhasil dihapus.'
            );
    }
}