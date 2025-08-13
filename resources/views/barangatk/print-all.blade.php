@extends('layouts')

@section('content')

@include('barangatk.create')

<main class="bg-white-500 flex-1 p-3 overflow-hidden">
    <div class="flex flex-col">
        <!-- Card Section Starts Here -->
        <div class="mx-2 mb-4 flex justify-between flex-row">
            <p class="text-xl font-bold">Tabel Barang Tetap</p>
            <div>
                <button data-modal='tambahModal' class="modal-trigger fa fa-plus bg-green-500 hover:bg-green-800 text-white font-bold py-2 px-4 rounded-full">
                    Tambah Barang
                </button>
            </div>
        </div>
        <div>
            <a href="{{ route('barangatk.index') }}">kembali</a>
        </div>
        <!-- Form untuk Print Checkbox -->
        <form action="{{ route('barangatk.printSelected') }}" method="POST" id="print-form">
            @csrf
            <div class="p-3">
                <table class="table-responsive w-full rounded mb-2">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="border px-4 py-2">No.</th>
                            <th class="border w-1/7 px-4 py-2">Image</th>
                            <th class="border w-1/4 px-4 py-2">Nama Barang</th>
                            <th class="border w-1/6 px-4 py-2">Kode Barang</th>
                            <th class="border w-1/5 px-4 py-2">Kategori Barang</th>
                            <th class="border w-1/7 px-4 py-2">Qty.</th>
                            <th class="border w-1/7 px-4 py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($barang_atk as $data)
                        <tr>
                            <td class="border px-4 py-2">{{ $loop->iteration }}</td>                            

                        <td class="border px-4 py-4">
                            <img src="{{ asset('images/'.$data->gambar_brg) }}" class="zoomable-image -pointer rounded shadow-lg" alt="Image of {{ $data->nama_brg }}">
                        </td>
                        <td class="border px-4 py-2">{{ $data->nama_brg }}</td>
                        <td class="border px-4 py-2">{{ $data->kode_brg_atk }}</td>
                        <td class="border px-4 py-2">{{ $data->kategori_brg_atk }}</td>
                        <td class="border px-4 py-2">{{ $data->stok_brg}}</td>
                            <td class="border px-4 py-2">
                                <input type="checkbox" name="selected_barangatk[]" value="{{ $data->id }}" class="select-item">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="flex p-2 items-center">
                    <a type="button" href="{{ route('barangatk.index') }}" class="fa fa-arrow-left bg-red-600 hover:bg-blue-800 text-white font-bold py-2 px-4 rounded-full">
                        Kembali
                    </a>
                    <div class="fa fa-print bg-blue-600 hover:bg-blue-800 text-white font-bold py-2 px-4 rounded-full mx-2">
                        checkbox select all :
                        <label class="switch">
                            <input type="checkbox" id="select-all">
                        </label>
                    </div>
                    <button type="submit" class="fa fa-print bg-blue-600 hover:bg-blue-800 text-white font-bold py-2 px-4 rounded-full">
                        Print Selected
                    </button>
                </div>
            </div>
        </form>
    </div>
</main>

<script>
    document.getElementById('select-all').addEventListener('click', function(event) {
        let checkboxes = document.querySelectorAll('.select-item');
        checkboxes.forEach(function(checkbox) {
            checkbox.checked = event.target.checked;
        });
    });
</script>

@endsection
