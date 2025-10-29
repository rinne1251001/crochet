@foreach ($patterns as $pattern)
    <a href="{{ route('patterns.show', $pattern) }}">
        <div class="list-card">
            <div>{{ $pattern->title }}</div>
            <div>{{ $pattern->body }}</div>
            <div>{{ $pattern->created_at }}｜{{ $pattern->user->name }}</div>
        </div>
    </a>
@endforeach


{{ $patterns->links() }}