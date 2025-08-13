<a class="justify-center bg-warning cursor-pointer rounded p-1 mx-1 text-white">
    <button data-modal="editModal{{ $data->id }}" class="modal-trigger fas fa-edit"></button>
    @include('barangtetap.edit')
</a>
<a class="bg-black cursor-pointer rounded p-1 mx-1 text-white" href="{{ route('barangtetap.printSingle', $data->id) }}">
    <i class="fa fa-print"></i>
</a>
    <a href="{{ route('barangtetap.delete', $data->id) }}" class="bg-red-500 cursor-pointer rounded p-1 mx-1 text-white" method="post">
    @csrf
    @method('post')
    <i class="fas fa-trash"></i>
</a>

