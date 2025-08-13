@extends('layouts')

@section('content')
        <div class="flex flex-1">
            {{-- modal edit --}}
            <!--Main-->
            <main class="bg-white-500 flex-1 p-3 lg:p-2 overflow-hidden">
                    <!-- Card Sextion Starts Here -->
                <div class="flex flex-1 flex-col md:flex-row lg:flex-row mx-2">
                        @include('kategori.create-kategori')  

                        @include('kategori.create-kode')

                        @include('kategori.create-ruangan')
                    </div>
                    <div class="flex flex-1  flex-col md:flex-row lg:flex-row mx-2">
                        <!--Horizontal form-->
                         <div class="mb-2 border-solid border-grey-light rounded border shadow-sm w-full md:w-1/2 lg:w-1/2" action="{{ route('kategori.show_kategori') }}" method="get">
                            <div class="bg-gray-300 px-2 py-3 border-solid border-gray-400 border-b">
                                Tabel Kategori
                            </div>
                            <div class="p-3">
                                 <table class="table-responsive w-full rounded">
                                    <thead class="bg-gray-200">
                                        <tr>
                                            <th class="border w-1/6 px-4 py-2">No.</th>
                                            <th class="border w-1/2 px-4 py-2">List Kategori</th>
                                            <th class="border w-1/6 px-4 py-2">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody action="{{ route('kategori.show_kategori') }}" method="get">
                                        @foreach ($kategori as $data)
                                        <tr>
                                            <td class="border px-4 py-2">{{ $loop->iteration }}</td>
                                            <td class="border px-4 py-2">{{ $data->kategori_brg }}</td>
                                            <td class="border px-4 py-2 flex">
                                                <a class="justify-center bg-warning cursor-pointer rounded p-1 mx-1 text-white">
                                                    <button data-modal="editModalkategori{{ $data->id }}" class="modal-trigger fas fa-edit"></button>
                                                    @include('kategori.edit-kategori')
                                                </a>
                                                
                                                 <a href="{{ route('kategori.delete_kategori', $data->id) }}" class="bg-red-500 cursor-pointer rounded p-1 mx-1 text-white" method="post">
                                                @csrf
                                                <i class="fas fa-trash"></i>
                                            </a>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    
                                </table>
                            </div>
                        </div>
                        <!--/Horizontal form-->

                        <!--Underline form-->
                        <div class="mb-2 md:mx-2 lg:mx-2 border-solid border-gray-light rounded border shadow-sm w-full md:w-1/2 lg:w-1/2" action="{{ route('kategori.show_kode') }}" method="get">
                            <div class="bg-gray-300 px-2 py-3 border-solid border-gray-400 border-b">
                                Tabel Kode
                            </div>
                            <div class="p-3">
                                <table class="table-responsive w-full rounded">
                                    <thead class="bg-gray-200">
                                        <tr>
                                            <th class="border w-1/6 px-4 py-2">No.</th>
                                            <th class="border w-1/2 px-4 py-2">List Kode</th>
                                            <th class="border w-1/6 px-4 py-2">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody action="{{ route('kategori.show_kode') }}" method="post">
                                        @foreach ($kodebarang as $data)
                                            
                                        <tr>
                                            <td class="border px-4 py-2">{{ $loop->iteration }}</td>
                                            <td class="border px-4 py-2">{{ $data->kode_brg  }}</td>
                                            <td class="border px-4 py-2 flex">
                                                <a class="justify-center bg-warning cursor-pointer rounded p-1 mx-1 text-white">
                                                    <button data-modal="editModalkode{{ $data->id }}" class="modal-trigger fas fa-edit"></button>
                                                    @include('kategori.edit-kode')
                                                </a>
                                                
                                                 <a href="{{ route('kategori.delete_kode', $data->id) }}" class="bg-red-500 cursor-pointer rounded p-1 mx-1 text-white" method="post">
                                                @csrf
                                                <i class="fas fa-trash"></i>
                                            </a>
                                            </td>
                                        </tr>
                                        @endforeach
                                        
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!--/Underline form-->
                        <div class="mb-2 border-solid border-gray-light rounded border shadow-sm w-full md:w-1/2 lg:w-1/2" action="{{ route('kategori.show_kode') }}" method="get">
                            <div class="bg-gray-300 px-2 py-3 border-solid border-gray-400 border-b">
                                Tabel Ruangan
                            </div>
                            <div class="p-3">
                                <table class="table-responsive w-full rounded">
                                    <thead class="bg-gray-200">
                                        <tr>
                                            <th class="border w-1/6 px-4 py-2">No.</th>
                                            <th class="border w-1/2 px-4 py-2">Ruangan</th>
                                            <th class="border w-1/6 px-4 py-2">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody action="{{ route('kategori.show_ruangan') }}" method="get">
                                        @foreach ($ruangan as $data)
                                            
                                        <tr>
                                            <td class="border px-4 py-2">{{ $loop->iteration }}</td>
                                            <td class="border px-4 py-2">{{ $data->ruangan  }}</td>
                                            <td class="border px-4 py-2 flex">
                                                <a class="justify-center bg-warning cursor-pointer rounded p-1 mx-1 text-white">
                                                    <button data-modal="editModalruangan{{ $data->id }}" class="modal-trigger fas fa-edit"></button>
                                                    @include('kategori.edit-ruangan')
                                                </a>
                                                
                                                 <a href="{{ route('kategori.delete_ruangan', $data->id) }}" class="bg-red-500 cursor-pointer rounded p-1 mx-1 text-white" method="post">
                                                @csrf
                                                <i class="fas fa-trash"></i>
                                            </a>
                                            </td>
                                        </tr>
                                        @endforeach
                                        
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
            </main>
            <!--/Main-->
        </div>
    </div>

</div>

<script src="{{ asset('main.js') }}"></script>
@endsection