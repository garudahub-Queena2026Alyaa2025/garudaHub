<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Penawaran - Garuda Hub</title>
</head>
<body>
    <h1>Detail Penawaran</h1>

    <p><strong>Proyek:</strong> {{ $bid->project->judul }}</p>
    <p><strong>Developer:</strong> {{ $bid->developer->nama }}</p>
    <p><strong>Harga Penawaran:</strong> Rp{{ number_format($bid->harga) }}</p>
    <p><strong>Durasi:</strong> {{ $bid->durasi }} hari</p>
    <p><strong>Proposal:</strong> {{ $bid->proposal }}</p>
    <p><strong>Status Pemenang:</strong> {{ $bid->is_winner ? 'Ya' : 'Tidak' }}</p>

    @if (auth()->user()->role === 'developer' && (int) $bid->developer_id === (int) auth()->id())
        <a href="{{ route('bids.edit', $bid->id) }}">Edit Penawaran</a>
        |
    @endif
    <a href="{{ route('bids.index') }}">Kembali</a>
</body>
</html>