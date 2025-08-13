@extends('layouts')

@section('content')
<h1>Data Barang ATK Terpilih</h1>

@if($barang_atk->isEmpty())
    <p>Tidak ada data yang dipilih.</p>
@else
    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
        <thead>
            <tr>
                <th>No</th>
                <th>Kategori Barang ATK</th>
                <th>Kode Barang ATK</th>
                <th>Nama Barang</th>
                <th>Stock Barang</th>
                <th>Gambar Barang</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @foreach ($barang_atk as $data)
            <tr>
                <td>{{ $no++ }}</td>
                <td>{{ $data->kategori_brg_atk }}</td>
                <td>{{ $data->kode_brg_atk }}</td>
                <td>{{ $data->nama_brg }}</td>
                <td>{{ $data->stok_brg }}</td>
                <td>{{ $data->gambar_brg }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endif

<a href="{{ route('barangatk.index') }}" class="text-blue-600 hover:underline">Kembali</a>
@endsection