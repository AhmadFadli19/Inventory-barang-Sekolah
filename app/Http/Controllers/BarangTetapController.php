<?php

namespace App\Http\Controllers;

use App\Models\ruangan;
use App\Models\kodebarang;
use App\Models\barangtetap;
use Illuminate\Http\Request;
use App\Models\kategoribarang;
use Illuminate\Support\Facades\Validator;

class BarangTetapController extends Controller
{
    public function index(Request $request)
{
        $kodebarang = kodebarang::all();
        $kategoribarang = kategoribarang::all();
        $ruangan = ruangan::all();

$search = $request->input('search');
    if ($search) {
        // Jika ada pencarian, ambil data tanpa paginasi
        $barang_tetap = BarangTetap::where('nama_barang', 'like', '%' . $search . '%')->get();
    } else {
        // Jika tidak ada pencarian, ambil data dengan paginasi
        $barang_tetap = BarangTetap::paginate(10);
    }

    return view('barangtetap.index', compact('barang_tetap', 'search', 'kodebarang', 'kategoribarang', 'ruangan'));
}


    function create () {
        $kategoribarang = kategoribarang::all();
        $kodebarang = kategoribarang::all();
        $ruangan = ruangan::all();
        return view('barangtetap.create', compact('kategoribarang', 'kodebarang', 'ruangan'));
    
    }

    public function print_all()
    {
        $barang_tetap = barangtetap::get();
        $kategoribarang = kategoribarang::all();
        $kodebarang = kodebarang::all();
        $ruangan = ruangan::all();
        return view('barangtetap.print-all', compact('barang_tetap', 'kategoribarang', 'kodebarang', 'ruangan'));
    }


    public function submit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kategori_brg_tetap' => 'required|string|max:255',
            'kode_brg_tetap' => 'required|string|max:255',
            'nama_brg' => 'required|string|max:255',
            'kondisi_brg' => 'required|string|max:255',
            'stok_brg' => 'required|integer',
            'ruangan' => 'required|string|max:255',
            'gambar_brg' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
    
        // Cek apakah validasi gagal
        if ($validator->fails()) {
            return redirect()->back()
                            ->withErrors($validator)
                            ->withInput()
                            ->with('error', 'Ada data yang belum benar!');
        }
    

        // Buat instance baru dari model BarangTetap
    $barang_tetap = new BarangTetap();
    $barang_tetap->kategori_brg_tetap = $request->kategori_brg_tetap;
    $barang_tetap->kode_brg_tetap = $request->kode_brg_tetap;
    $barang_tetap->nama_brg = $request->nama_brg;
    $barang_tetap->kondisi_brg = $request->kondisi_brg;
    $barang_tetap->stok_brg = $request->stok_brg;
    $barang_tetap->ruangan = $request->ruangan;
    

    if ($request->hasFile('gambar_brg')) {
        $request->file('gambar_brg')->move('images/', $request->file('gambar_brg')->getClientOriginalName());
        $barang_tetap->gambar_brg = $request->file('gambar_brg')->getClientOriginalName();
    }

    $barang_tetap->save();
    return redirect()->route('barangtetap.index');
    }


    public function show(Request $request) {
    $selectedIds = $request->input('selected_barang_tetap', []);
    $barang_tetap = barangtetap::whereIn('id', $selectedIds)->get();
    $kategoribarang = kategoribarang::all();
    $kodebarang = kodebarang::all();
    
    return view('barangtetap.show', compact('barang_tetap', 'kategoribarang', 'kodebarang'));
}

public function printSelected(Request $request)
{
    $selected_ids = $request->input('selected_barangtetap', []);

    if (empty($selected_ids)) {
        return redirect()->back()->with('error', 'No items selected for printing.');
    }

    $barang_tetap = BarangTetap::whereIn('id', $selected_ids)->get();

    return view('barangtetap.print', compact('barang_tetap'));
}

public function printSingle($id)
{
    // Retrieve the single item based on the provided ID
    $barang_tetap = BarangTetap::findOrFail($id);

    // Pass the item to the view for printing
    return view('barangtetap.print-single', compact('barang_tetap'));
}




    function edit($id) {
        $barang_tetap = barangtetap::find($id);
        return view('barangtetap.edit', compact('barang_tetap'));
    }

    function update(Request $request, $id) {
        $barang_tetap = barangtetap::find($id);
        $barang_tetap->kategori_brg_tetap = $request->kategori_brg_tetap;
        $barang_tetap->kode_brg_tetap = $request->kode_brg_tetap;
        $barang_tetap->nama_brg = $request->nama_brg;
        $barang_tetap->stok_brg = $request->stok_brg;
        $barang_tetap->kondisi_brg = $request->kondisi_brg;
        $barang_tetap->ruangan = $request->ruangan;
        
        if($request->hasFile('gambar_brg')) {
            $request->file('gambar_brg')->move('images/', $request->file('gambar_brg')->getClientOriginalName());
            $barang_tetap->gambar_brg = $request->file('gambar_brg')->getClientOriginalName();
        }
        $barang_tetap->update();

        return redirect()->route('barangtetap.index');
    }

    function delete($id) {
        $barang_tetap = barangtetap::find($id);
        $barang_tetap->delete();

        return redirect()->route('barangtetap.index');
    }

    function search(Request $request) {
        $kodebarang = kodebarang::all();
        $kategoribarang = kategoribarang::all();
        $ruangan = ruangan::all();
    
        $search = $request->search;
        $data_barang = barangtetap::where('nama_brg', 'like', "%$search%")
                        ->orWhere('kode_brg_tetap', 'like', "%$search%")
                        ->orWhere('kategori_brg_tetap', 'like', "%$search%")
                        ->orWhere('ruangan', 'like', "%$search%")
                        ->get();
    
        return view('barangtetap.index', [
            'barang_tetap' => $data_barang
        ], compact('kodebarang', 'kategoribarang', 'ruangan'));
    }
}