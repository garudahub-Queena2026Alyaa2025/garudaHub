
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Penawaran - Garuda Hub</title>
</head>
<body>
    <h1>Daftar Penawaran Garuda Hub</h1>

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

    @if (auth()->user()->role === 'developer')
        <a href="{{ route('bids.create') }}">+ Tambah Penawaran</a>
    @endif

    <br><br>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>No</th>
                <th>Proyek</th>
                <th>Developer</th>
                <th>Harga</th>
                <th>Durasi (Hari)</th>
                <th>Pemenang</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($bids as $bid)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $bid->project->judul }}</td>
                    <td>{{ $bid->developer->nama }}</td>
                    <td>Rp{{ number_format($bid->harga) }}</td>
                    <td>{{ $bid->durasi }}</td>
                    <td>{{ $bid->is_winner ? 'Ya' : 'Tidak' }}</td>

                    <td>
                        <a href="{{ route('bids.show', $bid->id) }}">
                            Detail
                        </a>

                        @if (
                            auth()->user()->role === 'developer'
                            && (int) $bid->developer_id === (int) auth()->id()
                        )
                            |
                            <a href="{{ route('bids.edit', $bid->id) }}">
                                Edit
                            </a>

                            <form action="{{ route('bids.destroy', $bid->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus penawaran ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit">Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Belum ada penawaran.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
