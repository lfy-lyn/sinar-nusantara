<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = DB::table('barangs')
            ->leftJoin('categories', 'categories.id', '=', 'barangs.category_id')
            ->select(
                'barangs.*',
                'categories.name as category_name'
            )
            ->orderBy('barangs.id', 'desc')
            ->get();

        $categories = DB::table('categories')
            ->orderBy('name', 'asc')
            ->get();

        return view('admin.barang.index', compact('barangs', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'SKU' => 'required',
            'nama_barang' => 'required',
            'category_id' => 'required',
            'satuan' => 'required',
            'harga_pokok' => 'required|numeric',
            'harga_jual' => 'required|numeric'
        ]);

        DB::table('barangs')->insert([
            'SKU' => $request->SKU,
            'nama_barang' => $request->nama_barang,
            'category_id' => $request->category_id,
            'satuan' => $request->satuan,
            'harga_pokok' => $request->harga_pokok,
            'harga_jual' => $request->harga_jual,
            'is_active' => $request->is_active ?? 1,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Barang berhasil ditambahkan'
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'SKU' => 'required',
            'nama_barang' => 'required',
            'category_id' => 'required',
            'satuan' => 'required',
            'harga_pokok' => 'required|numeric',
            'harga_jual' => 'required|numeric'
        ]);

        DB::table('barangs')
            ->where('id', $id)
            ->update([
                'SKU' => $request->SKU,
                'nama_barang' => $request->nama_barang,
                'category_id' => $request->category_id,
                'satuan' => $request->satuan,
                'harga_pokok' => $request->harga_pokok,
                'harga_jual' => $request->harga_jual,
                'is_active' => $request->is_active ?? 1,
                'updated_at' => now()
            ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Barang berhasil diubah'
        ]);
    }

    public function destroy($id)
    {
        DB::table('barangs')
            ->where('id', $id)
            ->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Barang berhasil dihapus'
        ]);
    }
}