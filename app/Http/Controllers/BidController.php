<?php

namespace App\Http\Controllers;

use App\Models\Bid;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BidController extends Controller
{
    // Menampilkan penawaran sesuai role pengguna
    public function index()
    {
        $user = auth()->user();

        $query = Bid::with(['project', 'developer'])->latest();

        if ($user->role === 'developer') {
            $query->where('developer_id', $user->id);
        } elseif ($user->role === 'klien') {
            $query->whereHas('project', function ($q) use ($user) {
                $q->where('client_id', $user->id);
            });
        } else {
            abort_unless($user->role === 'admin', 403);
        }

        $bids = $query->get();

        return view('bids.index', compact('bids'));
    }

    // Form tambah penawaran untuk developer
    public function create()
    {
        abort_unless(auth()->user()->role === 'developer', 403);

        // Hanya menampilkan proyek terbuka yang belum pernah ditawar
        $projects = Project::where('status', 'terbuka')
            ->whereDoesntHave('bids', function ($query) {
                $query->where('developer_id', auth()->id());
            })
            ->get();

        return view('bids.create', compact('projects'));
    }

    // Menyimpan penawaran baru
    public function store(Request $request)
    {
        abort_unless(auth()->user()->role === 'developer', 403);

        $validated = $request->validate([
            'project_id' => [
                'required',
                Rule::exists('projects', 'id')
                    ->where(fn ($query) => $query->where('status', 'terbuka')),

                Rule::unique('bids', 'project_id')
                    ->where(fn ($query) => $query->where(
                        'developer_id',
                        auth()->id()
                    )),
            ],
            'harga' => 'required|integer|min:1',
            'durasi' => 'required|integer|min:1',
            'proposal' => 'required|string',
        ], [
            'project_id.exists' =>
                'Proyek tidak tersedia atau sudah ditutup.',

            'project_id.unique' =>
                'Kamu sudah mengirim penawaran untuk proyek ini.',
        ]);

        auth()->user()->bids()->create([
            'project_id' => $validated['project_id'],
            'harga' => $validated['harga'],
            'durasi' => $validated['durasi'],
            'proposal' => $validated['proposal'],
        ]);

        return redirect()->route('bids.index')
            ->with('success', 'Penawaran berhasil ditambahkan.');
    }

    // Memeriksa kepemilikan penawaran
    private function authorizeBidOwner(Bid $bid): void
    {
        abort_unless(
            auth()->user()->role === 'developer'
            && (int) $bid->developer_id === (int) auth()->id(),
            403
        );
    }

    // Menampilkan detail penawaran
    public function show(Bid $bid)
    {
        $bid->load(['project', 'developer']);

        $user = auth()->user();

        $canView = match ($user->role) {
            'admin' => true,
            'developer' => (int) $bid->developer_id === (int) $user->id,
            'klien' => (int) $bid->project->client_id === (int) $user->id,
            default => false,
        };

        abort_unless($canView, 403);

        return view('bids.show', compact('bid'));
    }

    // Form edit hanya untuk pemilik penawaran
    public function edit(Bid $bid)
    {
        $this->authorizeBidOwner($bid);

        return view('bids.edit', compact('bid'));
    }

    // Memperbarui penawaran
    public function update(Request $request, Bid $bid)
    {
        $this->authorizeBidOwner($bid);

        $validated = $request->validate([
            'harga' => 'required|integer|min:1',
            'durasi' => 'required|integer|min:1',
            'proposal' => 'required|string',
        ]);

        $bid->update($validated);

        return redirect()->route('bids.index')
            ->with('success', 'Penawaran berhasil diperbarui.');
    }

    // Menghapus penawaran
    public function destroy(Bid $bid)
    {
        $this->authorizeBidOwner($bid);

        $bid->delete();

        return redirect()->route('bids.index')
            ->with('success', 'Penawaran berhasil dihapus.');
    }
}
