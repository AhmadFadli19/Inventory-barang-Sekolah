
<!--Underline form-->
        <div class="mb-2 border-solid border-gray-light rounded border shadow-sm w-full md:w-1/2 lg:w-1/2">
            <form action="{{ route('kategori.submit_kategori') }}" method="post">
    @csrf
                            <div class="bg-gray-300 px-2 py-3 border-solid border-gray-400 border-b w-full">
                                Tambah Kategori
                            </div>
                            <div class="p-3">
                                <label class="block">
                                    <span class="text-sm font-medium text-slate-700">
                                        Nama Kategori Barang
                                    </span>
                                    <div class="flex">
                                        <input type="text" value="{{ old('kategori_brg') }}" name="kategori_brg" class="mt-1 px-3 py-2 bg-white border shadow-sm border-slate-300 placeholder-slate-400 block w-full rounded-lg" required/>
                                        <button class="ml-3 bg-green-500 hover:bg-green-800 text-white font-bold py-2 px-4 rounded-full">
                                            Submit
                                        </button>
                                    </div>
                                </label>
                            </div>
                    </form>
                        </div>
                        <!--/Underline form-->
