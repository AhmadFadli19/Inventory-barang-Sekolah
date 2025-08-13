@extends('layouts')

@section('content')
<h1>Data Barang tetap Terpilih</h1>

@if($barang_tetap->isEmpty())
    <p>Tidak ada data yang dipilih.</p>
@else
    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
        <thead>
            <tr>
                <th>No</th>
                <th>Kategori Barang tetap</th>
                <th>Kode Barang tetap</th>
                <th>Nama Barang</th>
                <th>Stock Barang</th>
                <th>kondisi barang</th>
                <th>Gambar Barang</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @foreach ($barang_tetap as $data)
            <tr>
                <td>{{ $no++ }}</td>
                <td>{{ $data->kategori_brg_tetap }}</td>
                <td>{{ $data->kode_brg_tetap }}</td>
                <td>{{ $data->nama_brg }}</td>
                <td>{{ $data->stok_brg }}</td>
                <td>{{ $data->kondisi_brg }}</td>
                <td>{{ $data->gambar_brg }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endif

<a href="{{ route('barangtetap.index') }}" class="text-blue-600 hover:underline">Kembali</a>
@endsection