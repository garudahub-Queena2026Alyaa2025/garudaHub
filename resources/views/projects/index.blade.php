<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Proyek - Garuda Hub</title>
</head>
<body>
    <h1>Daftar Proyek Garuda Hub</h1>

    <p>
        Selamat datang, {{ auth()->user()->nama }}!
        ({{ ucfirst(auth()->user()->role) }})
    </p>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>

    <br>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    {{-- Tombol khusus berdasarkan role --}}
    @if (auth()->user()->role === 'klien')
        <a href="{{ route('projects.create') }}">+ Tambah Proyek</a>
    @elseif (auth()->user()->role === 'developer')
        <a href="{{ route('bids.create') }}">+ Buat Penawaran</a>
    @endif

    <br><br>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>No</th>
                <th>Judul Proyek</th>
                <th>Kategori</th>
                <th>Budget</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($projects as $project)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $project->judul }}</td>

                    <td>{{ $project->kategori }}</td>

                    <td>
                        Rp{{ number_format($project->budget_min) }}
                        -
                        Rp{{ number_format($project->budget_max) }}
                    </td>

                    <td>{{ $project->status }}</td>

                    <td>
                        <a href="{{ route('projects.show', $project->id) }}">
                            Detail
                        </a>

                        {{-- Hanya klien pemilik proyek yang boleh mengedit dan menghapus --}}
                        @if (
                            auth()->user()->role === 'klien'
                            && (int) $project->client_id === (int) auth()->id()
                        )
                            |
                            <a href="{{ route('projects.edit', $project->id) }}">
                                Edit
                            </a>

                            <form action="{{ route('projects.destroy', $project->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus proyek ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit">Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Belum ada proyek.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
