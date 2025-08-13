@foreach ($barang_tetap as $data )
<div id='editModal{{ $data->id }}' class="modal-wrapper">
                <div class="overlay close-modal"></div>
                <div class="modal modal-centered">
                    <div class="modal-content shadow-lg p-5">
                        <div class="border-b p-2 pb-3 pt-0 mb-4">
                           <div class="flex justify-between items-center font-bold text-black">
                                Edit Barang
                                <span class='close-modal cursor-pointer px-3 py-1 rounded-full bg-gray-100 hover:bg-gray-200'>
                                    <i class="fas fa-times text-gray-700"></i>
                                </span>
                           </div>
                        </div>
                        <!-- Modal content -->
    
                        <form action="{{ route('barangtetap.update', $data->id) }}" method="post" enctype="multipart/form-data" id='form_id' class="w-full">
                            @csrf
                            <div class="flex flex-wrap -mx-3 mb-6">
                                <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
                                    <label class="block uppercase tracking-wide text-gray-700 text-xs font-light mb-1" for="grid-first-name">
                                        Edit File Gambar
                                    </label>
                                    <input class="mt-4" type="file" id="myFile" name="gambar_brg">
                                </div>
                                <div class="w-full md:w-1/2 px-3">
                                    <label class="block uppercase tracking-wide text-gray-700 text-xs font-light mb-1" for="grid-last-name">
                                        Edit Nama Barang
                                    </label>
                                    <input
                                        class="appearance-none block w-full bg-white hover:bg-gray-200 focus:bg-gray-200 border-gray-300 text-grey-darker border  rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white-500 focus:border-gray-600"
                                        id="grid-last-name" type="text" value="{{ $data->nama_brg }}" name="nama_brg">
                                </div>
                            </div>
                            <div class="flex flex-wrap -mx-3 mb-2">
                                <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
                                    <label class="block uppercase tracking-wide text-grey-darker text-xs font-light mb-1" for="grid-state">
                                        Edit Kode Barang
                                    </label>
                                    <div class="relative">
                                        <select
                                            class="block appearance-none w-full bg-grey-200 border border-grey-200 text-grey-darker py-3 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-grey"
                                            id="grid-state" name="kode_brg_tetap">
                                            <option>{{ $data->kode_brg_tetap }}</option>
                                            @foreach ( $kodebarang as $item)
                                            <option value="{{ $item->kode_brg }}">
                                                {{ $item->kode_brg }}
                                            </option>
                                            @endforeach
                                        </select>
                                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-grey-darker">
                                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                                <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"></path>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                                <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
                                    <label class="block uppercase tracking-wide text-grey-darker text-xs font-light mb-1" for="grid-state">
                                        Edit Kategori Barang
                                    </label>
                                    <div class="relative">
                                        <select
                                            class="block appearance-none w-full bg-grey-200 border border-grey-200 text-grey-darker py-3 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-grey"
                                            id="grid-state" name="kategori_brg_tetap">
                                            <option>{{ $data->kategori_brg_tetap }}</option>
                                            @foreach ( $kategoribarang as $item)
                                            <option value="{{ $item->kategori_brg }}">
                                                {{ $item->kategori_brg }}
                                            </option>
                                            @endforeach
                                        </select>
                                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-grey-darker">
                                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                                <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"></path>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-wrap -mx-3 mb-6">
                                <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
                                    <label class="block uppercase tracking-wide text-grey-darker text-xs font-light mb-1" for="grid-city">
                                        Kuantitas
                                    </label>
                                    <input
                                        class="appearance-none block w-full bg-grey-200 text-grey-darker border border-grey-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-grey"
                                        id="grid-city" input type="number" value="{{ $data->stok_brg }}" name="stok_brg">
                                </div>

                                <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
                                    <label class="block uppercase tracking-wide text-grey-darker text-xs font-light mb-1" for="grid-state">
                                        Pilih Ruangan
                                    </label>
                                    <div class="relative">
                                        <select
                                            class="block appearance-none w-full bg-grey-200 border border-grey-200 text-grey-darker py-3 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-grey"
                                            id="grid-state" name="ruangan">
                                            @foreach ( $ruangan as $item)
                                            <option value="{{ $item->ruangan }}">
                                                {{ $item->ruangan }}
                                            </option>
                                            @endforeach
                                        </select>
                                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-grey-darker">
                                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                                <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"></path>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
                                    <label class="block uppercase tracking-wide text-grey-darker text-xs font-light mb-1" for="grid-state" input type="text" name="kondisi_brg">
                                        Pilih Kondisi Barang
                                    </label>
                                    <div class="relative">
                                        <select
                                            class="block appearance-none w-full bg-grey-200 border border-grey-200 text-grey-darker py-3 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-grey"
                                            id="grid-state"  name="kondisi_brg">
                                            <option>{{ $data->kondisi_brg }}</option>
                                            <option>BAIK</option>
                                            <option>BURUK</option>
                                        </select>
                                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-grey-darker">
                                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                                <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"></path>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            </div>
            
                            <div class="mt-5">
                                <button class='bg-warning hover:bg-gray-500 text-white font-bold py-2 px-4 rounded'> Edit </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach



















                {{-- <form action="{{ route('barangtetap.update', $barang_tetap->id) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <label>kategori barang</label>
                    <input type="text" name="kategori_brg_tetap" value="{{ $barang_tetap->kategori_brg_tetap }}" class="form-control mb-2">
                    <label>kode barang</label>
                    <input type="text" name="kode_brg_tetap" value="{{ $barang_tetap->kode_brg_tetap }}" class="form-control mb-2">
                    <label>nama barang</label>
                    <input type="text" name="nama_brg" value="{{ $barang_tetap->nama_brg }}" class="form-control mb-2">
                    <label>stok barang</label>
                    <input type="text" name="stok_brg" value="{{ $barang_tetap->stok_brg }}" class="form-control mb-2">
                    <label>kondisi barang</label>
                    <input type="text" name="kondisi_brg" value="{{ $barang_tetap->kondisi_brg }}" class="form-control mb-2">
                    <label>gambaar_brg</label>
                    <input type="file" name="gambar_brg" value="{{ $barang_tetap->gambar_brg }}" class="form-control mb-2">
                
                    <button class="btn btn-sn btn-primary">EDIT</button>
    </form> --}}
