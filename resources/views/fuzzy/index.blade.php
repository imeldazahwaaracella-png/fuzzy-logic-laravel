<!DOCTYPE html>
<html>
<head>
    <title>DSS Fuzzy Logic - Kinerja Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
    <div class="container">
        <h2 class="text-center mb-4">Sistem Pendukung Keputusan - Fuzzy Logic</h2>

        {{-- Pesan sukses --}}
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- Form input data --}}
        <div class="card shadow p-3 mb-4">
            <h5 class="mb-3">Tambah Data Karyawan</h5>

            <form action="{{ route('fuzzy.store') }}" method="POST">
                @csrf
                <div class="row g-2">
                    <div class="col-md-3">
                        <input type="text" name="nama" class="form-control" placeholder="Nama" required>
                    </div>
                    <div class="col-md-3">
                        <input type="number" step="0.01" name="disiplin" class="form-control" placeholder="Disiplin" required>
                    </div>
                    <div class="col-md-3">
                        <input type="number" step="0.01" name="produktivitas" class="form-control" placeholder="Produktivitas" required>
                    </div>
                    <div class="col-md-3">
                        <input type="number" step="0.01" name="kerjasama" class="form-control" placeholder="Kerjasama" required>
                    </div>
                </div>

                <div class="text-end mt-3">
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>

        {{-- Tabel data karyawan --}}
        <div class="card shadow p-3">
            <table class="table table-bordered text-center">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Disiplin</th>
                        <th>Produktivitas</th>
                        <th>Kerjasama</th>
                        <th>Hasil Fuzzy</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $index => $d)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $d->nama }}</td>
                            <td>{{ $d->disiplin }}</td>
                            <td>{{ $d->produktivitas }}</td>
                            <td>{{ $d->kerjasama }}</td>
                            <td><strong>{{ $d->hasil_fuzzy ?? '-' }}</strong></td>
                            <td>
                                <form action="{{ route('fuzzy.destroy', $d->id) }}" method="POST" onsubmit="return confirm('Yakin hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">Belum ada data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="text-center mt-3">
                <a href="{{ route('hitung.fuzzy') }}" class="btn btn-primary">Hitung Fuzzy Logic</a>
            </div>
        </div>
    </div>
</body>
</html>
