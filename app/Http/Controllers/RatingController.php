<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Rating;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    public function store(Request $request, Project $project)
    {
        // Hanya klien pemilik project yang boleh memberi rating
        abort_unless($project->client_id === auth()->id(), 403);

        // Rating diberikan ke developer pemenang
        $winner = $project->bids()->where('is_winner', true)->first();
        if (! $winner) {
            return back()->withErrors(['nilai' => 'Belum ada developer pemenang di project ini.']);
        }

        // Satu project hanya boleh dirating sekali
        if ($project->rating()->exists()) {
            return back()->withErrors(['nilai' => 'Project ini sudah diberi rating.']);
        }

        // Validasi input
        $data = $request->validate([
            'nilai'  => ['required', 'integer', 'between:1,5'],
            'ulasan' => ['nullable', 'string', 'max:500'],
        ]);

        // Eloquent create = parameter binding (anti SQL Injection)
        Rating::create([
            'project_id'   => $project->id,
            'client_id'    => auth()->id(),
            'developer_id' => $winner->developer_id,
            'nilai'        => $data['nilai'],
            'ulasan'       => isset($data['ulasan']) ? strip_tags($data['ulasan']) : null,
        ]);

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Rating berhasil disimpan.');
    }
}
