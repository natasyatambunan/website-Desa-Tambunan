<x-adminlayout>
    <div class="container py-4">
        <h2 class="mb-4">Data Informasi Profil Desa</h2>

        <div class="mb-3">
            <a href="{{ route('home') }}" class="btn btn-success">
                + Tambah Informasi
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width: 40px;">No</th>
                        <th>Judul</th>
                        <th>Isi</th>
                        <th style="width: 120px;">Tanggal</th>
                        <th style="width: 120px;">Update</th>
                        <th style="width: 70px;">Edit</th>
                        <th style="width: 90px;">Hapus</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($informasis as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->title }}</td>
                            <td>{{ Str::limit(strip_tags($item->contents), 50) }}</td>
                            <td>{{ $item->created_at->format('d M Y') }}</td>
                            <td>{{ $item->updated_at->diffForHumans() }}</td>
                            <td>
                                <a href="{{ route('informasi.edit', $item->id) }}" class="btn btn-primary btn-sm">Edit</a>
                            </td>
                            <td>
                                <form action="{{ route('informasi.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus informasi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">Tidak ada data informasi</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-adminlayout>
