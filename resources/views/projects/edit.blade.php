
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Proyek - Garuda Hub</title>
</head>
<body>

    <h1>Edit Proyek</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('projects.update', $project->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="client_id">Pilih Klien</label><br>
        <select name="client_id" id="client_id" required>
            <option value="">-- Pilih Klien --</option>

            @foreach ($clients as $client)
                <option value="{{ $client->id }}"
                    {{ old('client_id', $project->client_id) == $client->id ? 'selected' : '' }}>
                    {{ $client->nama }}
                </option>
            @endforeach
        </select>
        <br><br>

        <label for="judul">Judul Proyek</label><br>
        <input type="text" name="judul" id="judul"
            value="{{ old('judul', $project->judul) }}" required>
        <br><br>

        <label for="deskripsi">Deskripsi</label><br>
        <textarea name="deskripsi" id="deskripsi" required>{{ old('deskripsi', $project->deskripsi) }}</textarea>
        <br><br>

        <label for="kategori">Kategori</label><br>
        <input type="text" name="kategori" id="kategori"
            value="{{ old('kategori', $project->kategori) }}" required>
        <br><br>

        <label for="budget_min">Budget Minimum</label><br>
        <input type="number" name="budget_min" id="budget_min"
            value="{{ old('budget_min', $project->budget_min) }}" min="0" required>
        <br><br>

        <label for="budget_max">Budget Maksimum</label><br>
        <input type="number" name="budget_max" id="budget_max"
            value="{{ old('budget_max', $project->budget_max) }}" min="0" required>
        <br><br>

        <label for="batas_lelang">Batas Lelang</label><br>
        <input type="date" name="batas_lelang" id="batas_lelang"
            value="{{ old('batas_lelang', \Carbon\Carbon::parse($project->batas_lelang)->format('Y-m-d')) }}"
            required>
        <br><br>

        <label for="status">Status</label><br>
        <select name="status" id="status" required>
            <option value="terbuka"
                {{ old('status', $project->status) == 'terbuka' ? 'selected' : '' }}>
                Terbuka
            </option>

            <option value="ditutup"
                {{ old('status', $project->status) == 'ditutup' ? 'selected' : '' }}>
                Ditutup
            </option>
        </select>
        <br><br>

        <button type="submit">Simpan Perubahan</button>
        <a href="{{ route('projects.index') }}">Kembali</a>

    </form>

</body>
</html>
