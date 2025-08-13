@extends('layouts')

@section('content')
            <main class="bg-white-300 flex-1 p-3 overflow-hidden">
                    <div class="flex flex-1 flex-col md:flex-row lg:flex-row mx-1">

                        <!-- card -->
                        <div class="rounded overflow-hidden shadow bg-white mx-2 w-full" action="{{ route('dashboard.index') }}" method="get">
                            <div class="px-6 py-3 border-b border-light-grey flex">
                                <div id="hidden" class="font-bold text-sm md:text-2xl p-2 w-1/2 md:w-full">History Pemakaian Barang</div>
                                <div id="laporan-title" class="hidden font-bold text-2xl p-2 w-full">Laporan History Pemakaian Barang</div>
                                    <form id="hidden" action="searchDashboard" method="get" class="w-1/2 md:w-1/4">
                                        <div class="flex p-2 relative items-center rounded bg-white border border-black">
                                            <input type="text" name="search" placeholder="Search History" class="h-9 w-full rounded-full bg-transparent px-4 py-1 text-gray-900 outline-none focus:outline-none" autocomplete="off" value="{{ isset($search) ? $search : '' }}">
                                            <button type="submit" class="rounded-full bg-blue-600 mx-2 px-2 py-2 text-white">
                                                <svg class="w-4 text-white dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                                                </svg>                        
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            <div class="table-responsive p-3">
                                <table class="table text-grey-darkest">
                                    <thead class="bg-grey-dark text-white text-normal">
                                    <tr>
                                        <th scope="col">No.</th>
                                        <th scope="col">Nama Barang</th>
                                        <th scope="col">Kode Barang</th>
                                        <th scope="col">Quantity</th>
                                        <th>Date</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        @if($history instanceof \Illuminate\Pagination\LengthAwarePaginator)
                                            @foreach ($history as $index => $id)
                                        <tr>
                                            <td class="border px-4 py-2">{{ $index + $history->firstItem() }}</td>
                                            <td class="border px-4 py-2">{{ $id->nama_brg }}</td>
                                            <td class="border px-4 py-2">{{ $id->kode_brg_atk }}</td>
                                            <td class="border px-4 py-2">{{ $id->kuantitas }}</td>
                                            <td class="border px-4 py-2">{{ $id->created_at->translatedFormat('l, j F Y H:i') }}</td>
                                        </tr>
                                        @endforeach
                                        @else
                                            @foreach ($history as $id)
                                        <tr>
                                            <td class="border px-4 py-2">{{ $loop->iteration }}</td>
                                            <td class="border px-4 py-2">{{ $id->nama_brg }}</td>
                                            <td class="border px-4 py-2">{{ $id->kode_brg_atk }}</td>
                                            <td class="border px-4 py-2">{{ $id->kuantitas }}</td>
                                            <td class="border px-4 py-2">{{ $id->created_at->translatedFormat('l, j F Y H:i') }}</td>
                                        </tr>
                                        @endforeach
                                        @endif
                                    
                                    </tbody>
                                </table>
                                <div class="flex justify-between">
                                        @if($history instanceof \Illuminate\Pagination\LengthAwarePaginator)
                                            {{ $history->links() }}
                                        @else
                                            <a id="hidden" href="{{ route('dashboard.index') }}" class="fa fa-arrow-left ml-2 rounded-full bg-red-600 px-4 py-2 text-white">
                                                Kembali
                                            </a>
                                        @endif
                                    <button id="print-btn" onclick="window.print()" class=" fa fa-print py-2 px-4 bg-blue-600 rounded-full hover:bg-blue-800 text-white">
                                        Print
                                    </button>
                                </div>
                            </div>
                        </div>
                        <!-- /card -->

                    </div>
                    <!-- /Cards Section Ends Here -->
                    <div id="hidden" class="mt-4 mx-3">
                        <div class="text-sm text-gray-500 my-1 justify-between w-full hidden md:block md:flex">
                            <p class="w-1/4">*Pilih Tanggal Pertama</p>
                            <p class="w-full">*Pilih Tanggal Terakhir</p>
                        </div> 
                        <form method="POST" action="{{ route('history.deleteByDate') }}">
                            @csrf
                            <div class="block md:flex lg:flex items-center mb-4 ">
                                <label for="start_date" class="mr-2">Tanggal Awal:</label>
                                <input type="date" name="start_date" id="start_date" class="border px-2 py-1 mr-4" required>
                                <br>
                                <label for="end_date" class="mr-2">Tanggal Akhir:</label>
                                <input type="date" name="end_date" id="end_date" class="border px-2 py-1 mr-4" required>
                                
                                <button type="submit" class="ml-2 rounded-full bg-red-600 px-4 py-2 text-white">
                                    Delete Jangka Waktu
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </main>
            <!--/Main-->
@endsection