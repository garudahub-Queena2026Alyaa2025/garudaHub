<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{

    public function index()
    {
        $projects = Project::with('client')->latest()->get();

        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        abort_unless(auth()->user()->role === 'klien', 403);

        return view('projects.create');
    }


    public function store(Request $request)
    {
        abort_unless(auth()->user()->role === 'klien', 403);

        $validated = $request->validate([
            'judul' => 'required|string|max:200',
            'deskripsi' => 'required|string',
            'kategori' => 'required|string|max:50',
            'budget_min' => 'required|integer|min:0',
            'budget_max' => 'required|integer|gte:budget_min',
            'batas_lelang' => 'required|date',
            'status' => 'required|in:terbuka,ditutup',
        ]);

        auth()->user()->projects()->create($validated);

        return redirect()->route('projects.index')
            ->with('success', 'Proyek berhasil ditambahkan.');
    }


    public function show(Project $project)
    {
        $project->load(['client', 'bids']);

        return view('projects.show', compact('project'));
    }


    public function edit(Project $project)
    {
        abort_unless(
            auth()->user()->role === 'klien'
            && $project->client_id === auth()->id(),
            403
        );

        return view('projects.edit', compact('project'));
    }


    public function update(Request $request, Project $project)
    {
        abort_unless(
            auth()->user()->role === 'klien'
            && $project->client_id === auth()->id(),
            403
        );

        $validated = $request->validate([
            'judul' => 'required|string|max:200',
            'deskripsi' => 'required|string',
            'kategori' => 'required|string|max:50',
            'budget_min' => 'required|integer|min:0',
            'budget_max' => 'required|integer|gte:budget_min',
            'batas_lelang' => 'required|date',
            'status' => 'required|in:terbuka,ditutup',
        ]);

        $project->update($validated);

        return redirect()->route('projects.index')
            ->with('success', 'Proyek berhasil diperbarui.');
    }


    public function destroy(Project $project)
    {
        abort_unless(
            auth()->user()->role === 'klien'
            && $project->client_id === auth()->id(),
            403
        );

        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'Proyek berhasil dihapus.');
    }
}
