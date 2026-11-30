
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Proyek - Garuda Hub</title>
</head>
<body>
    <h1>Tambah Proyek Baru</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('projects.store') }}" method="POST">
        @csrf


    <label for="client_id">Pilih Klien</label>

    <select name="client_id" id="client_id" required>
    <option value="">-- Pilih Klien --</option>

    @forelse ($clients as $client)
        <option value="{{ $client->id }}">
            {{ $client->nama }}
        </option>
    @empty
        <option value="" disabled>Belum ada data klien</option>
    @endforelse
    </select>

        <br><br>

        <label>Judul Proyek</label>
        <input type="text" name="judul" value="{{ old('judul') }}" required>
        <br><br>

        <label>Deskripsi</label>
        <textarea name="deskripsi" required>{{ old('deskripsi') }}</textarea>
        <br><br>

        <label>Kategori</label>
        <input type="text" name="kategori" value="{{ old('kategori') }}" required>
        <br><br>

        <label>Budget Minimum</label>
        <input type="number" name="budget_min" value="{{ old('budget_min') }}" min="0" required>
        <br><br>

        <label>Budget Maksimum</label>
        <input type="number" name="budget_max" value="{{ old('budget_max') }}" min="0" required>
        <br><br>

        <label>Batas Lelang</label>
        <input type="date" name="batas_lelang" value="{{ old('batas_lelang') }}" required>
        <br><br>

        <label>Status</label>
        <select name="status" required>
            <option value="terbuka">Terbuka</option>
            <option value="ditutup">Ditutup</option>
        </select>
        <br><br>

        <button type="submit">Simpan Proyek</button>
        <a href="{{ route('projects.index') }}">Kembali</a>
    </form>
</body>
</html>
