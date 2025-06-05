<x-adminlayout>
    <div class="container py-4">
        <h2 class="mb-4">Data Wisata & Budaya</h2>

        <div class="mb-3">
            <a href="{{ route('posts.createwisata') }}" class="btn btn-success">
                + Tambah Wisata/Budaya
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width: 40px;">No</th>
                        <th>Judul</th>
                        <th>Jenis</th>
                        <th style="width: 120px;">Tanggal</th>
                        <th style="width: 120px;">Update</th>
                        <th style="width: 120px;">Gambar</th>
                        <th style="width: 70px;">Edit</th>
                        <th style="width: 90px;">Hapus</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($wisatas as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->title }}</td>
                            <td>{{ $item->type }}</td>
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
                                <a href="{{ route('wisata.edit', $item->id) }}" class="btn btn-primary btn-sm">Edit</a>
                            </td>
                            <td>
                                <form action="{{ route('wisata.delete', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted">Tidak ada data wisata atau budaya</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-adminlayout>
