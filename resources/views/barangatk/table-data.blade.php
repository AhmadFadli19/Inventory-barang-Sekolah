@foreach ($barang_atk as $data)
    
<tr>
<td class="border px-4 py-2">{{ $loop->iteration }}</td>                            

                        <td class="border px-4 py-4">
                            <img src="{{ asset('images/'.$data->gambar_brg) }}" class="zoomable-image cursor-pointer rounded shadow-lg" alt="{{ $data->nama_brg }}">
                        </td>
                        <td class="border px-4 py-2">{{ $data->nama_brg }}</td>
                        <td class="border px-4 py-2">{{ $data->kode_brg_atk }}</td>
                        <td class="border px-4 py-2">{{ $data->kategori_brg_atk }}</td>
                        <td class="border px-4 py-2">{{ $data->stok_brg}}</td>
                        <td class="border px-4 py-2 action-cell">
                                @include('barangatk.action')
                        </td>
</tr>
@endforeach