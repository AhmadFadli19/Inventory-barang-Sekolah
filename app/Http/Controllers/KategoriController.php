<?php

namespace App\Http\Controllers;
use App\Models\ruangan;
use App\Models\kodebarang;
use Illuminate\Http\Request;
use App\Models\kategoribarang;

class KategoriController extends Controller
{
    function index() {
        $ruangan = ruangan::all();
        $kategori = kategoribarang::get();
        $kodebarang = kodebarang::all();
        return view('kategori.index', compact('kategori', 'kodebarang', 'ruangan'));
    }

    function show_kategori() { 
        $selected_ids = request('selected_kategori', []);
        $kategori = kategoribarang::whereIn('id', $selected_ids)->get();
        return view('kategori.show', compact('kategori'));
    }

    function show_kode() { 
        $selected_ids = request('selected_kategori', []);
        $kodebarang = kategoribarang::whereIn('id', $selected_ids)->get();
        return view('kategori.show', compact('kodebarang'));
    }
    function show_ruangan() { 
        $selected_ids = request('selected_kategori', []);
        $ruangan = kategoribarang::whereIn('id', $selected_ids)->get();
        return view('kategori.show', compact('ruangan'));
    }

    function create () {
        return view('kategori.index');
    }

    function submit_kategori(Request $request) {
        $kategori = new kategoribarang();
        $kategori->kategori_brg = $request->kategori_brg;
        $kategori->save();

        return redirect()->route('kategori.index');
    }


    function submit_kode(Request $request) {
        $kodebarang = new kodebarang();
        $kodebarang->kode_brg = $request->kode_brg;
        $kodebarang->save();

        return redirect()->route('kategori.index');
    }
    function submit_ruangan(Request $request) {
        $ruangan = new ruangan();
        $ruangan->ruangan = $request->ruangan;
        $ruangan->save();

        return redirect()->route('kategori.index');
    }


    function edit_kategori($id) {
        $kategori = kategoribarang::find($id);
        return view('kategori.edit-kategori', compact('kategori'));
    }
    function edit_kode($id) {
        $kodebarang = kodebarang::find($id);
        return view('kategori.edit-kode', compact('kodebarang'));
    }
    function edit_ruangan($id) {
        $ruangan = ruangan::find($id);
        return view('kategori.edit-ruangan', compact('ruangan'));
    }

    function update_kategori(Request $request, $id) {
        $kategori = kategoribarang::find($id);
        $kategori->kategori_brg = $request->kategori_brg;
        $kategori->update();

        return redirect()->route('kategori.index');
    }

    function update_kode(Request $request, $id) {
        $kodebarang = kodebarang::find($id);
        $kodebarang->kode_brg = $request->kode_brg;
        $kodebarang->update();

        return redirect()->route('kategori.index');
    }
    function update_ruangan(Request $request, $id) {
        $ruangan = ruangan::find($id);
        $ruangan->ruangan = $request->ruangan;
        $ruangan->update();

        return redirect()->route('kategori.index');
    }

    function delete_kategori($id) {
        $kategori = kategoribarang::find($id);
        $kategori->delete();

        return redirect()->route('kategori.index');
    }
    function delete_kode($id) {
        $kodebarang = kodebarang::find($id);
        $kodebarang->delete();

        return redirect()->route('kategori.index');
    }
    function delete_ruangan($id) {
        $ruangan = ruangan::find($id);
        $ruangan->delete();

        return redirect()->route('kategori.index');
    }
}
