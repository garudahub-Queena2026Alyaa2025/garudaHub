<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    // Aturan validasi dipakai bersama oleh store dan update
    private function rules(): array
    {
        return [
            'judul' => 'required|string|max:200',
            'deskripsi' => 'required|string|max:5000',
            'kategori' => 'required|string|max:50',
            'budget_min' => 'required|integer|min:0',
            'budget_max' => 'required|integer|gte:budget_min',
            'batas_lelang' => 'required|date',
            'status' => 'required|in:terbuka,ditutup',
        ];
    }

    // Membersihkan tag HTML dari input teks (pertahanan tambahan XSS;
    // pertahanan utamanya adalah output encoding {{ }} di Blade)
    private function clean(array $data): array
    {
        foreach (['judul', 'deskripsi', 'kategori'] as $field) {
            $data[$field] = trim(strip_tags($data[$field]));
        }

        return $data;
    }

    // Hanya klien pemilik proyek yang boleh mengubah/menghapus
    private function authorizeOwner(Project $project): void
    {
        abort_unless(
            auth()->user()->role === 'klien'
            && (int) $project->client_id === (int) auth()->id(),
            403
        );
    }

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

        $validated = $this->clean($request->validate($this->rules()));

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
        $this->authorizeOwner($project);

        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $this->authorizeOwner($project);

        $validated = $this->clean($request->validate($this->rules()));

        $project->update($validated);

        return redirect()->route('projects.index')
            ->with('success', 'Proyek berhasil diperbarui.');
    }

    public function destroy(Project $project)
    {
        $this->authorizeOwner($project);

        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'Proyek berhasil dihapus.');
    }
}