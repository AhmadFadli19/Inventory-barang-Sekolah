@foreach ($kategori as $data)
<div id='editModalkategori{{ $data->id }}' class="modal-wrapper">
    <div class="overlay close-modal"></div>
    <div class="modal modal-centered">
        <div class="modal-content shadow-lg p-5">
            <div class="border-b p-2 pb-3 pt-0 mb-4">
                <div class="text-black flex justify-between items-center font-bold">
                   Edit Kategori
                    <span class='close-modal cursor-pointer px-3 py-1 rounded-full bg-gray-100 hover:bg-gray-200'>
                        <i class="fas fa-times text-gray-700"></i>
                    </span>
               </div>
            </div>
            <!-- Modal content -->
            <form id='form_id' class="w-full" action="{{ route('kategori.update_kategori', $data->id) }}" method="post">
                @csrf
                <div class="flex flex-wrap -mx-3 mb-3">
                    <div class="w-full md:w-1/1 px-3">
                        <label class="block uppercase tracking-wide text-gray-700 text-xs font-light mb-1" for="grid-last-name">
                            Ganti Nama Kategori
                        </label>
                        <input type="text" name="kategori_brg" value="{{ $data->kategori_brg }}" class="appearance-none block w-full bg-white hover:bg-gray-200 focus:bg-gray-200 text-grey-darker border border-gray-300 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white-500 focus:border-gray-600">
                    </div>
                </div>
                <div class="mt-5">
                    <button class='bg-warning hover:bg-red-800 text-white font-bold py-2 px-4 rounded'> Edit </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach


{{-- @extends('layouts')

@section('content')
    <form action="{{ route('kategori.update_kategori', $kategori->id) }}" method="post">
        @csrf
        <label>kategori barang</label>
        <input type="text" name="kategori_brg" value="{{ $kategori->kategori_brg }}" class="form-control mb-2">
        <button class="btn btn-sn btn-primary">EDIT</button>
    </form>
@endsection --}}