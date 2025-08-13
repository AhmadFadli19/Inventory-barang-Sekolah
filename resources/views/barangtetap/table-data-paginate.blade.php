                            

                            @foreach ($barang_tetap as $index => $data)
                        <tr>
                            <td class="border px-4 py-2">{{ $index + $barang_tetap->firstItem() }}</td>                            
                            <td class="border px-4 py-4"><img src="{{ asset('images/'.$data->gambar_brg) }}" class="zoomable-image cursor-pointer rounded shadow-lg" alt="{{ $data->nama_brg }}"></td>
                            <td class="border px-4 py-2">{{ $data->nama_brg }}</td>
                            <td class="border px-4 py-2">{{ $data->kode_brg_tetap }}</td>   
                            <td class="border px-4 py-2">{{ $data->kategori_brg_tetap }}</td>
                            <td class="border px-4 py-2">{{ $data->stok_brg }}</td>
                            <td class="border px-4 py-2">{{ $data->ruangan }}</td>
                            <td class="border px-4 py-2">
                                @if ($data->kondisi_brg == 'BURUK')
                                    <div class="rounded p-4 uppercase h-5 bg-red-400 flex items-center justify-center text-white">
                                    {{ $data->kondisi_brg }}
                                </div>
                                @else 
                                <div class="rounded p-4 uppercase h-5 bg-green-400 flex items-center justify-center text-white">
                                    {{ $data->kondisi_brg }}
                                </div>
                                @endif
                            </td>
                            <td class="border px-4 py-2 action-cell">
                                @include('barangtetap.action')
                            </td>
                        </tr>
                        @endforeach