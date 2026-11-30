<?php

namespace App\Http\Controllers;

use App\Models\Bid;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;

class BidController extends Controller
{
    // Menampilkan semua penawaran
    public function index()
    {
        $bids = Bid::with(['project', 'developer'])->latest()->get();

        return view('bids.index', compact('bids'));
    }

    // Menampilkan form tambah penawaran
    public function create()
    {
        $projects = Project::where('status', 'terbuka')->get();
        $developers = User::where('role', 'developer')->get();

        return view('bids.create', compact('projects', 'developers'));
    }

    // Menyimpan penawaran baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'developer_id' => 'required|exists:users,id',
            'harga' => 'required|integer|min:1',
            'durasi' => 'required|integer|min:1',
            'proposal' => 'required|string',
        ]);

        $developer = User::where('id', $validated['developer_id'])
            ->where('role', 'developer')
            ->firstOrFail();

        $project = Project::where('id', $validated['project_id'])
            ->where('status', 'terbuka')
            ->firstOrFail();

        Bid::create($validated);

        return redirect()->route('bids.index')
            ->with('success', 'Penawaran berhasil ditambahkan.');
    }

    // Menampilkan detail penawaran
    public function show(Bid $bid)
    {
        $bid->load(['project', 'developer']);

        return view('bids.show', compact('bid'));
    }

    // Menampilkan form edit penawaran
    public function edit(Bid $bid)
    {
        return view('bids.edit', compact('bid'));
    }

    // Memperbarui penawaran
    public function update(Request $request, Bid $bid)
    {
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
        $bid->delete();

        return redirect()->route('bids.index')
            ->with('success', 'Penawaran berhasil dihapus.');
    }
}
