@extends('layouts.app')

@section('title', 'Semua Destinasi')

@section('content')
<div class="container">
    <h1 class="page-title">Semua Destinasi</h1>

    <div class="layout-filter">
        <form method="GET" action="{{ route('destinations.index') }}" class="filter">
            <label for="q" class="filter-title">Cari</label>
            <input type="text" id="q" name="q" value="{{ request('q') }}" class="input" placeholder="Nama atau lokasi">

            <p class="filter-title">Kategori</p>
            @foreach ($categories as $c)
                <label class="check">
                    <input type="checkbox" name="kategori[]" value="{{ $c->slug }}" @checked(in_array($c->slug, $selected, true))>
                    {{ $c->name }}
                </label>
            @endforeach

            <label for="urut" class="filter-title">Urutkan</label>
            <select id="urut" name="urut" class="input">
                @foreach (['populer' => 'Terpopuler', 'rating' => 'Rating tertinggi', 'termurah' => 'Tiket termurah', 'terbaru' => 'Terbaru'] as $value => $label)
                    <option value="{{ $value }}" @selected(request('urut', 'populer') === $value)>{{ $label }}</option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-primary">Terapkan</button>
            <a href="{{ route('destinations.index') }}" class="link">Reset</a>
        </form>

        <section>
            <div class="grid grid-3">
                @forelse ($destinations as $d)
                    @include('partials.card', ['d' => $d])
                @empty
                    <p>Destinasi tidak ditemukan. Coba ubah kata kunci atau filter.</p>
                @endforelse
            </div>
            {{ $destinations->links() }}
        </section>
    </div>
</div>
@endsection
