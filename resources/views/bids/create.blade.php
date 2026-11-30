
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Penawaran - Garuda Hub</title>
</head>
<body>
    <h1>Tambah Penawaran Baru</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('bids.store') }}" method="POST">
        @csrf

        <label for="project_id">Pilih Proyek</label>
        <select name="project_id" id="project_id" required>
            <option value="">-- Pilih Proyek --</option>

            @forelse ($projects as $project)
                <option value="{{ $project->id }}"
                    {{ old('project_id') == $project->id ? 'selected' : '' }}>
                    {{ $project->judul }}
                </option>
            @empty
                <option value="" disabled>Belum ada proyek terbuka</option>
            @endforelse
        </select>
        <br><br>

        <label for="developer_id">Pilih Developer</label>
        <select name="developer_id" id="developer_id" required>
            <option value="">-- Pilih Developer --</option>

            @forelse ($developers as $developer)
                <option value="{{ $developer->id }}"
                    {{ old('developer_id') == $developer->id ? 'selected' : '' }}>
                    {{ $developer->nama }}
                </option>
            @empty
                <option value="" disabled>Belum ada data developer</option>
            @endforelse
        </select>
        <br><br>

        <label for="harga">Harga Penawaran</label>
        <input type="number" name="harga" id="harga"
            value="{{ old('harga') }}" min="1" required>
        <br><br>

        <label for="durasi">Durasi (Hari)</label>
        <input type="number" name="durasi" id="durasi"
            value="{{ old('durasi') }}" min="1" required>
        <br><br>

        <label for="proposal">Proposal</label>
        <textarea name="proposal" id="proposal" required>{{ old('proposal') }}</textarea>
        <br><br>

        <button type="submit">Simpan Penawaran</button>
        <a href="{{ route('bids.index') }}">Kembali</a>
    </form>
</body>
</html>
