@extends('layouts')

@section('content')
<div class="p-3">
    <table class="px-3 table-responsive w-full rounded">
        <thead class="bg-gray-200">
            <tr>
                <th class="border w-1/3 px-4 py-2">Nama Barang</th>
                <th class="border w-1/3 px-4 py-2">Kode Barang</th>
                <th class="border w-1/3 px-4 py-2">Kategori Barang</th>
                <th class="border w-1/7 px-4 py-2">Qty.</th>
                <th class="border w-1/5 px-4 py-2">Ruangan</th>
                <th class="border w-1/7 px-4 py-2">Kondisi</th>
            </tr>
        </thead>
        <tbody>
                <tr>
                    <td class="border px-4 py-2">{{ $barang_tetap->nama_brg }}</td>
                    <td class="border px-4 py-2">{{ $barang_tetap->kode_brg_tetap }}</td>   
                    <td class="border px-4 py-2">{{ $barang_tetap->kategori_brg_tetap }}</td>
                    <td class="border px-4 py-2">{{ $barang_tetap->stok_brg }}</td>
                    <td class="border px-4 py-2">{{ $barang_tetap->ruangan }}</td>
                    <td class="border px-4 py-2">
                        @if ($barang_tetap->kondisi_brg == 'BURUK')
                            <div class="rounded p-4 uppercase h-5 bg-red-500 flex items-center justify-center text-white">
                            {{ $barang_tetap->kondisi_brg }}
                        </div>
                        @else
                        <div class="rounded p-4 uppercase h-5 bg-green-400 flex items-center justify-center text-white">
                            {{ $barang_tetap->kondisi_brg }}
                        </div>
                        @endif
                    </td>
                </tr>                       
        </tbody>
    </table>
    <div class="flex justify-between my-3 mx-1">
        <a id="hidden" href="{{ route('barangtetap.index') }}" class="fa fa-arrow-left ml-2 rounded-full bg-red-600 px-4 py-2 text-white">
            Kembali
        </a>
        <button id="print-btn" onclick="window.print()" class=" fa fa-print py-2 px-4 bg-blue-600 rounded-full hover:bg-blue-800 text-white">
            Print
        </button>
    </div>
</div>
@endsection
