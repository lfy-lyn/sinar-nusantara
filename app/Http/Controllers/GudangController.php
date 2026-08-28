<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GudangController extends Controller
{
    public function index()
    {
        $gudangs = DB::table('gudangs')
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.gudang.index', compact('gudangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        DB::table('gudangs')->insert([
            'name' => $request->name,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Gudang berhasil ditambahkan'
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required'
        ]);

        DB::table('gudangs')
            ->where('id', $id)
            ->update([
                'name' => $request->name,
                'updated_at' => now()
            ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Gudang berhasil diubah'
        ]);
    }

    public function destroy($id)
    {
        DB::table('gudangs')
            ->where('id', $id)
            ->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Gudang berhasil dihapus'
        ]);
    }
}