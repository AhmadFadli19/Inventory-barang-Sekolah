
<!--Underline form-->
        <div class="mb-2 md:mx-2 lg:mx-2 border-solid border-gray-light rounded border shadow-sm w-full md:w-1/2 lg:w-1/2">
            <form action="{{ route('kategori.submit_kode') }}" method="post">
    @csrf
                            <div class="bg-gray-300 px-2 py-3 border-solid border-gray-400 border-b">
                                Tambah Kode
                            </div>
                            <div class="p-3">
                                <label class="block">
                                    <span class="text-sm font-medium text-slate-700">
                                        Nama Kode Barang
                                    </span>
                                    <div class="flex">
                                        <input type="text" value="{{ old('kode_brg') }}" name="kode_brg" class="mt-1 px-3 py-2 bg-white border shadow-sm border-slate-300 placeholder-slate-400  block w-full rounded-lg" required/>
                                        <button class="ml-3 bg-green-500 hover:bg-green-800 text-white font-bold py-2 px-4 rounded-full">
                                            Submit
                                        </button>
                                    </div>
                                </label>
                            </div>
                    </form>

                        </div>
                        <!--/Underline form-->
