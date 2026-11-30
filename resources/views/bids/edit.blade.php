
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Penawaran - Garuda Hub</title>
</head>
<body>
    <h1>Edit Penawaran</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('bids.update', $bid->id) }}" method="POST">
        @csrf
        @method('PUT')

        <p><strong>Proyek:</strong> {{ $bid->project->judul }}</p>
        <p><strong>Developer:</strong> {{ $bid->developer->nama }}</p>

        <label>Harga Penawaran</label>
        <input type="number" name="harga"
               value="{{ old('harga', $bid->harga) }}" min="1" required>
        <br><br>

        <label>Durasi (Hari)</label>
        <input type="number" name="durasi"
               value="{{ old('durasi', $bid->durasi) }}" min="1" required>
        <br><br>

        <label>Proposal</label>
        <textarea name="proposal" required>{{ old('proposal', $bid->proposal) }}</textarea>
        <br><br>

        <button type="submit">Simpan Perubahan</button>
        <a href="{{ route('bids.index') }}">Kembali</a>
    </form>
</body>
</html>
