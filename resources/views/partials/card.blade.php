<article class="card">
    <a href="{{ route('destinations.show', $d) }}">
        <img src="{{ $d->image_url }}" alt="Foto {{ $d->name }}" loading="lazy">
    </a>
    <div class="card-body">
        @if ($showCategory ?? true)
            <span class="muted">{{ $d->category->name }}</span>
        @endif
        <h3>{{ $d->name }}</h3>
        <p class="meta"><span class="rating">{{ $d->rating_text }}</span> <strong>{{ $d->price_label }}</strong></p>
        <a class="link" href="{{ route('destinations.show', $d) }}">Lihat Detail....</a>
    </div>
</article>
