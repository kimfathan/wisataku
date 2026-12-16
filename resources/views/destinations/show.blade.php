@extends('layouts.app')

@section('title', $destination->name)

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
@endpush

@section('content')
<div class="container">
    @if ($errors->any())
        <div class="flash flash-error">Ulasan belum tersimpan. <a href="#ulasan">Periksa form ulasan</a>.</div>
    @endif

    <h1 class="page-title tight">{{ $destination->name }}</h1>
    <p class="sub">
        {{ $destination->category->name }} &middot;
        <span class="rating">{{ $destination->rating_text }}</span>
        ({{ $destination->reviews_count }} ulasan pengunjung)
    </p>

    <div class="detail-grid">
        <div>
            <figure class="destination-photo">
                <img class="hero-photo" src="{{ $destination->image_url }}" alt="Foto {{ $destination->name }}">
                @if ($photo = $destination->bundledPhoto())
                    <figcaption class="muted">
                        Foto oleh <a href="{{ $photo['source'] }}">{{ $photo['author'] }}</a> melalui Wikimedia Commons &middot;
                        <a href="https://creativecommons.org/licenses/{{ $photo['license'] }}/4.0/">CC {{ strtoupper($photo['license']) }} 4.0</a>
                        &middot; Ukuran disesuaikan
                    </figcaption>
                @endif
            </figure>

            <div class="box">
                <h2>Tentang Destinasi</h2>
                <p>{!! nl2br(e($destination->description)) !!}</p>
            </div>

            <dl class="box info">
                <dt>Jam buka</dt><dd>{{ $destination->hours_label }}</dd>
                <dt>Tiket</dt><dd>{{ $destination->price_label }}</dd>
                <dt>Alamat</dt><dd>{{ $destination->address }}</dd>
            </dl>
        </div>

        <aside class="box side">
            <h2>Lokasi</h2>
            <div id="map-detail" class="map small" aria-label="Peta lokasi {{ $destination->name }}"></div>
            <a class="btn btn-primary btn-block" target="_blank" rel="noopener"
               href="https://www.google.com/maps/dir/?api=1&destination={{ $destination->latitude }},{{ $destination->longitude }}">Petunjuk Arah</a>
        </aside>
    </div>

    <section id="ulasan" class="box reviews">
        <h2>Ulasan Pengunjung</h2>

        @auth
            <form method="POST" action="{{ route('reviews.store', $destination) }}" class="review-form">
                @csrf
                <p class="label">{{ $myReview ? 'Ubah ulasan Anda' : 'Tulis ulasan Anda' }}</p>
                <div class="stars-input" role="radiogroup" aria-label="Rating">
                    @for ($i = 5; $i >= 1; $i--)
                        <input type="radio" id="star{{ $i }}" name="rating" value="{{ $i }}" @checked((int) old('rating', $myReview->rating ?? 0) === $i)>
                        <label for="star{{ $i }}" title="{{ $i }} bintang"><span class="sr">{{ $i }} bintang</span>&#9733;</label>
                    @endfor
                </div>
                @error('rating') <p class="error">{{ $message }}</p> @enderror

                <label for="comment" class="label">Komentar</label>
                <textarea id="comment" name="comment" rows="3" class="input" placeholder="Ceritakan pengalamanmu">{{ old('comment', $myReview->comment ?? '') }}</textarea>
                @error('comment') <p class="error">{{ $message }}</p> @enderror

                <button type="submit" class="btn btn-primary">Kirim Ulasan</button>
            </form>
        @else
            <p class="notice">Ingin menulis ulasan? <a class="link" href="{{ route('login') }}">Masuk</a> atau <a class="link" href="{{ route('register') }}">daftar</a> terlebih dahulu.</p>
        @endauth

        <div class="review-list">
            @forelse ($reviews as $r)
                <article class="review">
                    <div class="review-head">
                        <strong>{{ $r->user->name }}</strong>
                        <span class="rating star">{{ str_repeat('★', $r->rating) }}{{ str_repeat('☆', 5 - $r->rating) }}</span>
                        <span class="muted">{{ $r->created_at->format('d/m/Y') }}</span>
                    </div>
                    @if ($r->comment)
                        <p>{{ $r->comment }}</p>
                    @endif
                    @auth
                        @if ($r->user_id === auth()->id())
                            <form method="POST" action="{{ route('reviews.destroy', $r) }}" class="inline" onsubmit="return confirm('Hapus ulasan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="link-btn">Hapus ulasan</button>
                            </form>
                        @endif
                    @endauth
                </article>
            @empty
                <p class="muted">Belum ada ulasan untuk destinasi ini.</p>
            @endforelse
        </div>

        {{ $reviews->fragment('ulasan')->links() }}
    </section>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const pos = @json([$destination->latitude, $destination->longitude]);
    const map = L.map('map-detail').setView(pos, 15);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);
    L.marker(pos).addTo(map);
</script>
@endpush
