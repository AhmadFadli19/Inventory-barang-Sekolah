@extends('layouts')

@section('content')
<div class="p-3">
    <table class="px-3 table-responsive w-full rounded">
        <thead class="bg-gray-200">
            <tr>
                <th class="border px-4 py-2">No.</th>
                <th class="border w-1/4 px-4 py-2">Nama Barang</th>
                <th class="border w-1/6 px-4 py-2">Kode Barang</th>
                <th class="border w-1/5 px-4 py-2">Kategori Barang</th>
                <th class="border w-1/7 px-4 py-2">Qty.</th>
                <th class="border w-1/5 px-4 py-2">Ruangan</th>
                <th class="border w-1/7 px-4 py-2">Kondisi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($barang_tetap as $data)
                <tr>
                    <td class="border px-4 py-2">{{ $loop->iteration }}</td>                            
                    <td class="border px-4 py-2">{{ $data->nama_brg }}</td>
                    <td class="border px-4 py-2">{{ $data->kode_brg_tetap }}</td>   
                    <td class="border px-4 py-2">{{ $data->kategori_brg_tetap }}</td>
                    <td class="border px-4 py-2">{{ $data->stok_brg }}</td>
                    <td class="border px-4 py-2">{{ $data->ruangan }}</td>
                    <td class="border px-4 py-2">
                        @if ($data->kondisi_brg == 'BURUK')
                            <div class="rounded p-4 uppercase h-5 bg-red-500 flex items-center justify-center text-white">
                            {{ $data->kondisi_brg }}
                        </div>
                        @else
                        <div class="rounded p-4 uppercase h-5 bg-green-400 flex items-center justify-center text-white">
                            {{ $data->kondisi_brg }}
                        </div>
                        @endif
                    </td>
                </tr>                       
            @endforeach
        </tbody>
    </table>
            <button id="print-btn" onclick="window.print()" class="ml-3 mt-4 fa fa-print py-2 px-4 bg-blue-600 rounded-full hover:bg-blue-800 text-white">
                Print
            </button>
</div>
@endsection
