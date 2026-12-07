@php
    $winner = $project->bids()->where('is_winner', true)->first();
    $rating = $project->rating;
@endphp

@if ($winner)
    <hr>
    <h3>Rating Developer</h3>

    @php
        $rataRata = \App\Models\Rating::where('developer_id', $winner->developer_id)->avg('nilai');
    @endphp
    <p>Rata-rata rating developer: {{ $rataRata ? number_format($rataRata, 1) : 'belum ada' }} / 5</p>

    @if ($rating)
        <p>Nilai: {{ $rating->nilai }} / 5</p>
        <p>Ulasan: {{ $rating->ulasan }}</p>
    @elseif (auth()->id() === $project->client_id)
        @if ($errors->any())
            <p style="color:red">{{ $errors->first() }}</p>
        @endif

        <form method="POST" action="{{ route('ratings.store', $project) }}">
            @csrf
            <p>
                <label>Nilai (1-5)</label>
                <select name="nilai" required>
                    @for ($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}">{{ $i }}</option>
                    @endfor
                </select>
            </p>
            <p>
                <label>Ulasan</label><br>
                <textarea name="ulasan" maxlength="500">{{ old('ulasan') }}</textarea>
            </p>
            <button type="submit">Kirim Rating</button>
        </form>
    @endif
@endif
