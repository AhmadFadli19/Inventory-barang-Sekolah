<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\ruangan;
use App\Models\barangatk;
use App\Models\kodebarang;
use Illuminate\Http\Request;
use App\Models\kategoribarang;
use App\Models\HistoryPenggunaan;
use Illuminate\Support\Facades\Validator;

class BarangAtkController extends Controller
{
    function index(Request $request) {
        $barang_atk = barangatk::all();
        $kategoribarang = kategoribarang::all();
        $kodebarang = kodebarang::all();
        $history = HistoryPenggunaan::all();

        $search = $request->input('search');
    if ($search) {
        // Jika ada pencarian, ambil data tanpa paginasi
        $barang_atk = Barangatk::where('nama_barang', 'like', '%' . $search . '%')->get();
    } else {
        // Jika tidak ada pencarian, ambil data dengan paginasi
        $barang_atk = Barangatk::paginate(10);
    }

        return view('barangatk.index', compact('barang_atk', 'kategoribarang', 'kodebarang', 'history'));
    }

    public function dashboard(Request $request) 
    {
        $history = HistoryPenggunaan::all();
        $barang_atk = barangatk::all();

        $search = $request->input('search');
    if ($search) {
        // Jika ada pencarian, ambil data tanpa paginasi
        $history = HistoryPenggunaan::where('nama_brg', 'like', '%' . $search . '%')->get();
    } else {
        // Jika tidak ada pencarian, ambil data dengan paginasi
        $history = HistoryPenggunaan::paginate(10);
    }
        return view('dashboard.index', compact('history', 'barang_atk', 'search'));
    }
    
    function searchDashboard(Request $request) {
        $history = HistoryPenggunaan::paginate(10);
        $barang_atk = barangatk::all();
    
    
        $search = $request->search;
        $data_barang = HistoryPenggunaan::where('nama_brg', 'like', "%$search%")
                        ->orWhere('kode_brg_atk', 'like', "%$search%")
                        ->orWhere('created_at', 'like', "%$search%")    
                        ->get();

    
        return view('dashboard.index', ['history' => $data_barang], compact('history', 'barang_atk'));

    }

    public function deleteByDate(Request $request)
    {
        // Validate the request
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        // Parse the dates
        $startDate = Carbon::parse($request->input('start_date'))->startOfDay();
        $endDate = Carbon::parse($request->input('end_date'))->endOfDay();

        // Delete records within the specified date range, including the entire day for end_date
        HistoryPenggunaan::whereBetween('created_at', [$startDate, $endDate])->delete();

        // Redirect back with a success message
        return redirect()->route('dashboard.index')->with('success', 'Records deleted successfully.');
    }

    public function ambilbarang($id)
    {
        $history = HistoryPenggunaan::paginate(1);
        $barang_atk = barangatk::find($id);
        return view('dashboard.pakaibarang', compact('history', 'barang_atk'));
    }

    public function pakaiBarang(Request $request, $id)
    {
        $barang_atk = barangatk::find($id);
        if ($barang_atk) {
            $kuantitas = $request->input('kuantitas');

            // Reduce stock
            $barang_atk->stok_brg -= $kuantitas;
            $barang_atk->save();

            // Create history entry
            HistoryPenggunaan::create([
                'nama_brg' => $barang_atk->nama_brg,
                'kode_brg_atk' => $barang_atk->kode_brg_atk,
                'kuantitas' => $kuantitas,
            ]);
        }

    return redirect()->route('barangatk.index');
    }

    

    public function print_all()
    {
        $barang_atk = barangatk::get();
        $kategoribarang = kategoribarang::all();
        $kodebarang = kodebarang::all();
        $ruangan = ruangan::all();
        return view('barangatk.print-all', compact('barang_atk', 'kategoribarang', 'kodebarang', 'ruangan'));
    }

    
    public function printSelected(Request $request)
    {
        $selected_ids = $request->input('selected_barangatk', []);

        if (empty($selected_ids)) {
            return redirect()->back()->with('error', 'No items selected for printing.');
        }

        $barang_atk = barangatk::whereIn('id', $selected_ids)->get();

        return view('barangatk.print', compact('barang_atk'));
    }

    public function printSingle($id)
    {
        // Retrieve the single item based on the provided ID
        $barang_atk = barangatk::findOrFail($id);

        // Pass the item to the view for printing
        return view('barangatk.print-single', compact('barang_atk'));
    }

    public function show(Request $request) {
        $selectedIds = $request->input('selected_barang_atk', []);
        $barang_atk = barangatk::whereIn('id', $selectedIds)->get();
        $kategoribarang = kategoribarang::all();
        $kodebarang = kodebarang::all();
        
        return view('barangatk.show', compact('barang_atk', 'kategoribarang', 'kodebarang'));
    }

    function create() {
        return view('barangatk.index');
    }

    function submit(Request $request) {
        $validator = Validator::make($request->all(), [
            'kategori_brg_atk' => 'required|string|max:255',
            'kode_brg_atk' => 'required|string|max:255',
            'nama_brg' => 'required|string|max:255',
            'stok_brg' => 'required|integer',
            'gambar_brg' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
    
        // Cek apakah validasi gagal
        if ($validator->fails()) {
            return redirect()->back()
                            ->withErrors($validator)
                            ->withInput()
                            ->with('error', 'Ada data yang belum benar!');
        }

        $barang_atk = new barangatk();
        $barang_atk->kategori_brg_atk = $request->kategori_brg_atk;
        $barang_atk->kode_brg_atk = $request->kode_brg_atk;
        $barang_atk->nama_brg = $request->nama_brg;
        $barang_atk->stok_brg = $request->stok_brg;

        if ($request->hasFile('gambar_brg')) {
            $request->file('gambar_brg')->move('images/', $request->file('gambar_brg')->getClientOriginalName());
            $barang_atk->gambar_brg = $request->file('gambar_brg')->getClientOriginalName();
        }

        $barang_atk->save();

        return redirect()->route('barangatk.index');
    }

    function edit($id) {
        $barang_atk = barangatk::find($id);
        return view('barangatk.edit', compact('barang_atk'));
    }

    function update(Request $request, $id) {
        $barang_atk = barangatk::find($id);
        $barang_atk->kategori_brg_atk = $request->kategori_brg_atk;
        $barang_atk->kode_brg_atk = $request->kode_brg_atk;
        $barang_atk->nama_brg = $request->nama_brg;
        $barang_atk->stok_brg = $request->stok_brg;
        
        if ($request->hasFile('gambar_brg')) {
            $request->file('gambar_brg')->move('images/', $request->file('gambar_brg')->getClientOriginalName());
            $barang_atk->gambar_brg = $request->file('gambar_brg')->getClientOriginalName();
        }

        $barang_atk->update();

        return redirect()->route('barangatk.index');
    }

    function delete($id) {
        $barang_atk = barangatk::find($id);
        $barang_atk->delete();

        return redirect()->route('barangatk.index');
    }

    function search(Request $request) {
        $kodebarang = kodebarang::all();
        $kategoribarang = kategoribarang::all();
    
        $search = $request->search;
        $data_barang = barangatk::where('nama_brg', 'like', "%$search%")
                        ->orWhere('kode_brg_atk', 'like', "%$search%")
                        ->orWhere('kategori_brg_atk', 'like', "%$search%")
                        ->get();
    
        return view('barangatk.index', [
            'barang_atk' => $data_barang
        ], compact('kodebarang', 'kategoribarang'));
    }
}