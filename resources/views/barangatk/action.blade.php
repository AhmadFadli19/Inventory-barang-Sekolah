    <a data-modal="editModal{{ $data->id }}" class="modal-trigger bg-warning cursor-pointer rounded p-1 mx-1 text-white">
        <i class="fas fa-edit"></i>
    </a>
    <a class="bg-black cursor-pointer rounded p-1 my-3 mx-1 text-white" href="{{ route('barangatk.printSingle', $data->id) }}">
        <i class="fa fa-print"></i>
    </a>
    </a>
        <a href="{{ route('barangatk.delete', $data->id) }}" class="bg-red-500 cursor-pointer rounded p-1 mx-1 text-white" method="post">
        @csrf
        @method('post')
        <i class="fas fa-trash"></i>
    </a>
<button data-modal="pakaiModal{{ $data->id }}" class="modal-trigger fa fa-minus mx-1 bg-red-700 hover:bg-red-800 text-white font-bold py-2 px-3 rounded"></button>
