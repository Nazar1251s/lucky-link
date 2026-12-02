<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Page A</title>
</head>
<body>
<p>
    Your link: <a href="{{ route('link.show', $link) }}">{{ route('link.show', $link) }}</a>
    (valid until {{ $link->expires_at }})
</p>

<form method="POST" action="{{ route('link.regenerate', $link) }}">
    @csrf
    <button type="submit">Regenerate link</button>
</form>

<form method="POST" action="{{ route('link.deactivate', $link) }}">
    @csrf
    <button type="submit">Deactivate link</button>
</form>

<form method="POST" action="{{ route('link.lucky', $link) }}">
    @csrf
    <button type="submit">Imfeelinglucky</button>
</form>

<a href="{{ route('link.history', $link) }}">History</a>

@if ($result = session('result'))
    <p>Number: {{ $result['number'] }}, {{ $result['is_win'] ? 'Win' : 'Lose' }}, amount: {{ $result['amount'] }}</p>
@endif

@isset($history)
    <ul>
        @forelse ($history as $item)
            <li>{{ $item->number }}, {{ $item->is_win ? 'Win' : 'Lose' }}, {{ $item->amount }}</li>
        @empty
            <li>No games yet.</li>
        @endforelse
    </ul>
@endisset
</body>
</html>
