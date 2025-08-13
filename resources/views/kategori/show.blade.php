@extends('layouts')

@section('content')

    <table class="table d-block">
            <tr>
                <th>No</th>
                <th>kategori barang</th>
                <th>kode barang</th>
            </tr>

    @php
        $no = 1;
        $selected_ids = request('selected_kategori', []); // Mengambil ID yang dipilih dari request
    @endphp
    @foreach ($kategori as $data)
        @if (in_array($data->id, $selected_ids))
            <tr>
                <td>{{ $no++ }}</td>
                <td>{{ $data->kategori_brg }}</td>
                <td>{{ $data->kode_brg }}</td>
            </tr>
        @endif
    @endforeach
</table>
    

@endsection