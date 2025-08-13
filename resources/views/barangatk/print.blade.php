@extends('layouts')
@section('content')
<div class="p-3 mx-3">
    <table class="table-responsive w-full rounded mb-2" enctype="multipart/form-data">
        <thead class="bg-gray-200">
            <tr>
                <th class="border w-1/7 px-4 py-2">No.</th>
                <th class="border w-1/3 px-4 py-2">Nama Barang</th>
                <th class="border w-1/3 px-4 py-2">Kode Barang</th>
                <th class="border w-1/3 px-4 py-2">Kategori Barang</th>
                <th class="border w-1/7 px-4 py-2">Qty.</th>
            </tr>
        </thead>
        <tbody>
            <div class="print-container">
                @foreach ($barang_atk as $data)
                    <tr>
                        <td class="border px-4 py-2">{{ $loop->iteration }}</td>
                        <td class="border px-4 py-2">{{ $data->nama_brg }}</td>
                        <td class="border px-4 py-2">{{ $data->kode_brg_atk }}</td>
                        <td class="border px-4 py-2">{{ $data->kategori_brg_atk }}</td>
                        <td class="border px-4 py-2">{{ $data->stok_brg}}</td>
                    </tr>
                @endforeach
            </div>
        </tbody>
    </table>
    <button id="print-btn" onclick="window.print()" class=" mt-2 fa fa-print py-2 px-4 bg-blue-600 rounded-full hover:bg-blue-800 text-white">
        Print
    </button>
</div>
@endsection 