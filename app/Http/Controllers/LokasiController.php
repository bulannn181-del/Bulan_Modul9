<?php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use Illuminate\Http\Request;

class LokasiController extends Controller
{
    // Get all lokasi
    public function index()
    {
        return Lokasi::all();
    }

    // Create a new lokasi
    public function store(Request $request)
    {
        $request->validate([
            'nama_lokasi' => 'required|string|max:255',
            'alamat'      => 'required|string|max:255',
            'latitude'    => 'required',
            'longtititude'  => 'required',
        ]);

        return Lokasi::create($request->all());
    }

    // Get a single lokasi by ID
    public function show($id)
    {
        return Lokasi::find($id);
    }

    // Update a lokasi by ID
    public function update(Request $request, $id)
    {
        $lokasi = Lokasi::find($id);

        $request->validate([
            'nama_lokasi' => 'required|string|max:255',
            'alamat'      => 'required|string|max:255',
            'latitude'    => 'required',
            'longtititude'  => 'required',
        ]);

        $lokasi->update($request->all());

        return $lokasi;
    }

    // Delete a lokasi by ID
    public function destroy($id)
    {
        return Lokasi::destroy($id);
    }
}
