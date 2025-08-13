@extends('layouts')

@section('content')
<div class="p-3 mx-3">
    <table class="table-responsive w-full rounded mb-2" enctype="multipart/form-data">
        <thead class="bg-gray-200">
            <tr>
                <th class="border w-1/3 px-4 py-2">Nama Barang</th>
                <th class="border w-1/3 px-4 py-2">Kode Barang</th>
                <th class="border w-1/3 px-4 py-2">Kategori Barang</th>
                <th class="border w-1/7 px-4 py-2">Qty.</th>
            </tr>
        </thead>
        <tbody>
            <div class="print-container">
                    <tr>
                        <td class="border px-4 py-2">{{ $barang_atk->nama_brg }}</td>
                        <td class="border px-4 py-2">{{ $barang_atk->kode_brg_atk }}</td>
                        <td class="border px-4 py-2">{{ $barang_atk->kategori_brg_atk }}</td>
                        <td class="border px-4 py-2">{{ $barang_atk->stok_brg}}</td>
                    </tr>
            </div>
        </tbody>
    </table>
    <div class="flex justify-between my-3">
        <a id="hidden" href="{{ route('barangatk.index') }}" class="fa fa-arrow-left ml-2 rounded-full bg-red-600 px-4 py-2 text-white">
            Kembali
        </a>
        <button id="print-btn" onclick="window.print()" class=" fa fa-print py-2 px-4 bg-blue-600 rounded-full hover:bg-blue-800 text-white">
            Print
        </button>
    </div>
</div>
@endsection