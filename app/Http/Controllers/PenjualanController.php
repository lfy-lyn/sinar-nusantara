<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    public function index()
    {
        $penjualans = DB::table('penjualans')
            ->leftJoin('gudangs', 'gudangs.id', '=', 'penjualans.gudang_id')
            ->leftJoin('users', 'users.id', '=', 'penjualans.user_id')
            ->select(
                'penjualans.*',
                'gudangs.name as gudang_name',
                'users.name as user_name'
            )
            ->orderBy('penjualans.id', 'desc')
            ->get();

        $gudangs = DB::table('gudangs')
            ->orderBy('name', 'asc')
            ->get();

        $barangs = DB::table('barangs')
            ->where('is_active', 1)
            ->orderBy('nama_barang', 'asc')
            ->get();

        return view('admin.penjualan.index', compact(
            'penjualans',
            'gudangs',
            'barangs'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_invoice' => 'required',
            'gudang_id' => 'required',
            'tanggal' => 'required',
            'items' => 'required|array',
            'items.*.barang_id' => 'required',
            'items.*.qty' => 'required|numeric|min:1'
        ]);

        DB::beginTransaction();

        try {

            $total = 0;

            foreach ($request->items as $item) {

                $barang = DB::table('barangs')
                    ->where('id', $item['barang_id'])
                    ->first();

                if (!$barang) {
                    throw new \Exception('Barang tidak ditemukan');
                }

                $subtotal = $barang->harga_jual * $item['qty'];

                $total += $subtotal;
            }

            $penjualanId = DB::table('penjualans')->insertGetId([
                'no_invoice' => $request->no_invoice,
                'gudang_id' => $request->gudang_id,
                'user_id' => auth()->id(),
                'tanggal' => $request->tanggal,
                'total' => $total,
                'status' => 'selesai',
                'created_at' => now(),
                'updated_at' => now()
            ]);

            foreach ($request->items as $item) {

                $barang = DB::table('barangs')
                    ->where('id', $item['barang_id'])
                    ->first();

                $subtotal = $barang->harga_jual * $item['qty'];

                DB::table('penjualan_details')->insert([
                    'penjualan_id' => $penjualanId,
                    'barang_id' => $barang->id,
                    'qty' => $item['qty'],
                    'harga_jual' => $barang->harga_jual,
                    'subtotal' => $subtotal,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Transaksi berhasil disimpan'
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        $penjualan = DB::table('penjualans')
            ->where('id', $id)
            ->first();

        $details = DB::table('penjualan_details')
            ->join('barangs', 'barangs.id', '=', 'penjualan_details.barang_id')
            ->where('penjualan_details.penjualan_id', $id)
            ->select(
                'penjualan_details.*',
                'barangs.nama_barang',
                'barangs.SKU'
            )
            ->get();

        return response()->json([
            'penjualan' => $penjualan,
            'details' => $details
        ]);
    }

    public function destroy($id)
    {
        DB::beginTransaction();

        try {

            DB::table('penjualan_details')
                ->where('penjualan_id', $id)
                ->delete();

            DB::table('penjualans')
                ->where('id', $id)
                ->delete();

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Transaksi berhasil dihapus'
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}