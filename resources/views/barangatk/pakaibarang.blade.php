@foreach ($barang_atk as $data)
<div id='pakaiModal{{ $data->id }}' class="modal-wrapper">
    <div class="overlay close-modal"></div>
    <div class="modal modal-centered">
        <div class="modal-content shadow-lg p-5">
            <div class="border-b p-2 pb-3 pt-0 mb-4">
                <div class="flex justify-between items-center font-bold">
                    Pakai Barang
                    <span class='close-modal cursor-pointer px-3 py-1 rounded-full bg-gray-100 hover:bg-gray-200'>
                        <i class="fas fa-times text-gray-700"></i>
                    </span>
                </div>
            </div>
            <!-- Modal content -->
            <form id='form_id' class="w-full" action="{{ route('barangatk.pakai', ['id' => $data->id]) }}" method="post">
                @csrf
                <div class="flex flex-wrap -mx-3 mb-3">
                    <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
                        <label class="block uppercase tracking-wide text-grey-darker text-xs font-light mb-1" for="grid-state">
                            Nama Barang
                        </label>
                        <input type="text" name="nama_brg" readonly value="{{ $data->nama_brg }}" class="block w-full bg-grey-200 border border-grey-200 text-grey-darker py-3 px-4 rounded leading-tight focus:outline-none focus:bg-white focus:border-grey">
                    </div>
                    <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
                        <label class="block uppercase tracking-wide text-grey-darker text-xs font-light mb-1" for="grid-state">
                            Kode Barang
                        </label>
                        <input type="text" name="kode_brg_atk" value="{{ $data->kode_brg_atk }}" class="block w-full bg-grey-200 border border-grey-200 text-grey-darker py-3 px-4 rounded leading-tight focus:outline-none focus:bg-white focus:border-grey">
                    </div>
                </div>
                <div class="flex flex-wrap -mx-3 mb-6">
                    <div class="w-full md:w-1/3 px-3 mb-6 md:mb-0">
                        <label class="block uppercase tracking-wide text-grey-darker text-xs font-light mb-1" for="grid-city">
                            Kuantitas
                        </label>
                        <input
                            class="appearance-none block w-full bg-grey-200 text-grey-darker border border-grey-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-grey"
                            id="kuantitas" type="number" name="kuantitas" required>
                    </div>
                </div>
                <div class="mt-5">
                    <button type='submit' class='bg-red-500 hover:bg-red-800 text-white font-bold py-2 px-4 rounded'> Pakai </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach