@extends('layouts')

@section('content')

@include('barangatk.create')

@include('barangatk.edit')

@include('barangatk.pakaibarang')
<!--Main-->
            <main class="bg-white-500 flex-1 p-1 overflow-hidden">

                <div class="flex flex-col">
                    <!-- Card Sextion Starts Here -->
                    <div class="mx-2 flex justify-between flex-row">
                    <p class="text-sm md:text-xl font-bold p-2">Tabel Barang ATK/Habis Pakai</p>
                    @if (session('error'))
                        <div class="flex items-center justify-center p-4 w-1/4 text-sm bg-yellow-100 text-yellow-800 border border-yellow-300 rounded-lg dark:bg-gray-800 dark:text-yellow-300 dark:border-yellow-800" role="alert">
                            <svg class="flex-shrink-0 inline w-4 h-4 me-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z"/>
                            </svg>
                            <div class="mx-2">
                                <span class="font-medium">{{ session('error') }}</span>
                            </div>
                        </div>
                    @endif
                    <div class="flex mx-1">
                        <div class="p-2">
                            <button data-modal='tambahModal' class="modal-trigger mx-2 fa fa-plus bg-green-500 hover:bg-green-800 text-white font-bold text-xs md:text-base py-1 px-1 md:py-3 md:px-4 rounded-full">
                                Tambah Barang
                            </button>
                        </div>
                        <form action="searchAtk" method="get">
                            <div class="flex p-2 relative items-center rounded bg-white border border-black">
                                <input type="text" name="search" placeholder="Search Data" class="h-9 w-full rounded-full bg-transparent px-4 py-1 text-gray-900 outline-none focus:outline-none" autocomplete="off" value="{{ isset($search) ? $search : '' }}">
                                <button type="submit" class="rounded-full bg-blue-600 mx-2 px-2 py-2 text-white">
                                    <svg class="w-4 text-white dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                                    </svg>                        
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                    <div class="p-3">
            <table class="table-responsive w-full rounded mb-2" enctype="multipart/form-data">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="border px-4 py-2">No.</th>
                        <th class="border w-1/7 px-4 py-2">Image</th>
                        <th class="border w-1/4 px-4 py-2">Nama Barang</th>
                        <th class="border w-1/6 px-4 py-2">Kode Barang</th>
                        <th class="border w-1/5 px-4 py-2">Kategori Barang</th>
                        <th class="border w-1/7 px-4 py-2">Qty.</th>
                        <th class="border w-1/6 px-4 py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @if($barang_atk instanceof \Illuminate\Pagination\LengthAwarePaginator)
                            @include('barangatk.table-data-paginate')
                        @else
                            @include('barangatk.table-data')
                        @endif
                </tbody>
            </table>
            <div class="mt-4">
                @if($barang_atk instanceof \Illuminate\Pagination\LengthAwarePaginator)
                {{ $barang_atk->links() }}
                <div class="flex justify-between items-center mt-3">
                    <a href="{{ route('barangatk.print-all') }}"  class="fa fa-print bg-blue-600 hover:bg-blue-800 text-white font-bold py-2 px-4 rounded-full">
                        Print All
                    </a>
                </div>
                    @else
                        <a href="{{ route('barangatk.index') }}" class="rounded-full bg-red-600 px-4 py-2 text-white">
                            Kembali
                        </a>
                    @endif
            </div>
        </div>
                        </div>
                </div>
                    <!-- /Cards Section Ends Here -->
                    <div id="imageModal" class="fixed inset-0 hidden flex items-center justify-center z-50" style="background-color: rgba(0, 0, 0, 0.6);">
                        <!-- Modal Header -->
                        <div class="bg-white rounded-lg shadow-lg max-w-2xl w-full p-6 relative">
                            <button id="closeModalBtn" class="absolute text-xl w-5 text-gray-500 hover:text-gray-800">&times;</button>
                            <div class="flex justify-between items-center mx-6">
                                <h3 class="font-semibold text-sm">Tarik gambar untuk menggerakkan gambar / Scroll mouse untuk zoom gambar</h3>
                            </div>
                            <!-- Zoomable Image Container -->
                            <div id="imageContainer" class="overflow-hidden mt-4">
                                <img id="modalImage" src="" class="w-full h-auto cursor-grab transform transition-transform duration-300" alt="Zoomed Image">
                            </div>
                        </div>
                    </div>
            </main>

@endsection
            <!--/Main-->