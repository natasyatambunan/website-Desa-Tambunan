<x-adminlayout>
    <div class="container py-4">
        <h2 class="mb-4">Data Fasilitas</h2>

        <div class="mb-3">
            <a href="{{ route('posts.createfasilitas') }}" class="btn btn-success">
                + Tambah Fasilitas
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width: 40px;">No</th>
                        <th>Judul</th>
                        <th>Isi</th>
                        <th>Tipe</th>
                        <th>Alamat</th>
                        <th style="width: 120px;">Tanggal</th>
                        <th style="width: 120px;">Update</th>
                        <th style="width: 120px;">Gambar</th>
                        <th style="width: 70px;">Edit</th>
                        <th style="width: 90px;">Hapus</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fasilitass as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($item->title, 20) }}</td>
                            <td>{{ Str::limit(strip_tags($item->body), 50) }}</td>
                            <td>{{ $item->type }}</td>
                            <td>{{ $item->address }}</td>
                            <td>{{ $item->created_at->format('d M Y') }}</td>
                            <td>{{ $item->updated_at->diffForHumans() }}</td>
                            <td>
                                @if($item->image)
                                    <img src="data:image/jpeg;base64,{{ $item->image }}" alt="Gambar" width="100">
                                @else
                                    Tidak ada gambar
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('fasilitas.edit', $item->id) }}" class="btn btn-primary btn-sm">Edit</a>
                            </td>
                            <td>
                                <form action="{{ route('fasilitas.delete', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus fasilitas ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center text-muted">Tidak ada data fasilitas</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-adminlayout>
