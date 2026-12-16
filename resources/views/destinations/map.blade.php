@extends('layouts.app')

@section('title', 'Peta Destinasi')

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
@endpush

@section('content')
<div class="container">
    <h1 class="page-title">Peta Destinasi</h1>

    <form method="GET" action="{{ route('destinations.map') }}" class="searchbar light">
        <label for="q">Cari Lokasi</label>
        <div class="row">
            <input type="text" id="q" name="q" value="{{ request('q') }}" class="input" placeholder="Nama destinasi atau lokasi">
            <button type="submit" class="btn btn-primary btn-round">Cari</button>
        </div>
    </form>

    <div class="map-layout">
        <div id="map" class="map" aria-label="Peta lokasi destinasi"></div>
        <aside class="map-list">
            @forelse ($destinations as $i => $d)
                <div class="mini" data-pin="{{ $i }}" tabindex="0" role="button">
                    <strong>{{ $d->name }}</strong>
                    <div class="meta"><span class="rating star">&#9733; {{ $d->rating_text }}</span> &middot; {{ $d->category->name }}</div>
                    <a class="link" href="{{ route('destinations.show', $d) }}">Lihat Detail....</a>
                </div>
            @empty
                <p>Lokasi tidak ditemukan.</p>
            @endforelse
        </aside>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const data = @json($markers);
    const map = L.map('map').setView([-2.5, 118], 5);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const esc = s => String(s).replace(/[&<>"']/g, ch => ({'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[ch]));

    const pins = data.map(m => L.marker([m.lat, m.lng]).addTo(map).bindPopup(
        '<strong>' + esc(m.name) + '</strong><br>' + esc(m.category) + ' &middot; ' + esc(m.rating) +
        '<br><a href="' + m.url + '">Lihat Detail</a>'
    ));

    if (data.length) {
        map.fitBounds(data.map(m => [m.lat, m.lng]), {padding: [40, 40], maxZoom: 14});
    }

    document.querySelectorAll('[data-pin]').forEach(el => {
        const go = ev => {
            if (ev.target.closest('a')) return;
            const i = Number(el.dataset.pin);
            map.setView([data[i].lat, data[i].lng], 15);
            pins[i].openPopup();
        };
        el.addEventListener('click', go);
        el.addEventListener('keydown', ev => { if (ev.key === 'Enter') go(ev); });
    });
</script>
@endpush
