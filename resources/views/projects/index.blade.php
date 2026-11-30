<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Proyek - Garuda Hub</title>
</head>
<body>
    <h1>Daftar Proyek Garuda Hub</h1>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>

    <br>


    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif


    <a href="{{ route('projects.create') }}">+ Tambah Proyek</a>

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
                        |

                        <a href="{{ route('projects.edit', $project->id) }}">
                            Edit
                        </a>

                        <form action="{{ route('projects.destroy', $project->id) }}"
                              method="POST">
                            @csrf
                            @method('DELETE')

                            <button type="submit">Hapus</button>
                        </form>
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
