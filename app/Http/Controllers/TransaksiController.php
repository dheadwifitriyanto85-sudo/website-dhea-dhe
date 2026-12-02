<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Barang;

class TransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $transaksis = Transaksi::latest()->get();
        $barangs = Barang::all();

        return view('transaksi.index', compact('transaksis', 'barangs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $barangs = Barang::all();

        $tanggal = date('ymd');
        $lastTransaksi = Transaksi::latest()->first();
        $urutan = $lastTransaksi ? (int)substr($lastTransaksi->kode_trx, -3) + 1 : 1;
        $kodeOtomatis = 'TR' . $tanggal . str_pad($urutan, 3, '0', STR_PAD_LEFT);

        return view('transaksi.create', compact('barangs', 'kodeOtomatis'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_trx' => 'required',
            'kode_brng' => 'required',
            'jumlah' => 'required|integer|min:1',
        ]);

        $barang = Barang::where('kode_brng', $request->kode_brng)->first();

        if (!$barang) {
            return back()->withErrors(['kode_brng' => 'Barang tidak ditemukan.']);
        }

        if ($request->jumlah > $barang->jumlah) {
            return back()->withErrors(['jumlah' => 'Stok tidak mencukupi! Sisa stok saat ini: ' . $barang->jumlah]);
        }

        $subTotal = (int) $request->jumlah * (int) $barang->harga;
        
        Transaksi::create([
            'kode_trx' => 'TR' .date('ymd') . rand(1,9),
            'kode_brng' => $request->kode_brng,
            'jumlah' => $request->jumlah,
            'sub_total' => $subTotal, 
        ]);

        $barang->jumlah = $barang->jumlah - $request->jumlah;
        $barang->save();

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dan stok telah diperbarui!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaksi $transaksi)
    {
        return view('transaksi.show', compact('transaksi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaksi $transaksi)
    {
        $barangs = Barang::all();
        return view('transaksi.edit', compact('transaksi', 'barangs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaksi $transaksi)
    {
        $request->validate([
            'kode_trx' => 'required',
            'kode_brng' => 'required',
            'jumlah' => 'required|integer|min:1',
        ]);

        $barang = Barang::where('kode_brng', $request->kode_brng)->first();
        $subTotal = (int) $request->jumlah * (int) $barang->harga;

        $transaksi->update([
            'kode_trx' => $request->kode_trx,
            'kode_brng' => $request->kode_brng,
            'jumlah' => (int) $request->jumlah,
            'sub_total' => $subTotal,
        ]);

        return redirect()->route('transaksi.index')
        ->with('success', 'Data transaksi berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaksi $transaksi)
    {
        $transaksi->delete();
        
        return redirect()->route('transaksi.index')
        ->with('success', 'Data transaksi berhasil dihapus');
    }
}