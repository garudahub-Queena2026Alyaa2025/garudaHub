<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Proyek - Garuda Hub</title>
</head>
<body>
    <h1>Detail Proyek</h1>

    <p><strong>Judul:</strong> {{ $project->judul }}</p>
    <p><strong>Klien:</strong> {{ $project->client->nama }}</p>
    <p><strong>Deskripsi:</strong> {{ $project->deskripsi }}</p>
    <p><strong>Kategori:</strong> {{ $project->kategori }}</p>
    <p><strong>Budget Minimum:</strong> Rp{{ number_format($project->budget_min) }}</p>
    <p><strong>Budget Maksimum:</strong> Rp{{ number_format($project->budget_max) }}</p>
    <p><strong>Batas Lelang:</strong> {{ $project->batas_lelang }}</p>
    <p><strong>Status:</strong> {{ $project->status }}</p>

    @if (auth()->user()->role === 'klien' && (int) $project->client_id === (int) auth()->id())
        <a href="{{ route('projects.edit', $project->id) }}">Edit Proyek</a>
        |
    @endif
    <a href="{{ route('projects.index') }}">Kembali</a>
</body>
</html>