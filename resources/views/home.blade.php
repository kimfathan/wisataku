@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<section class="hero" aria-labelledby="hero-title">
    <div class="hero-background" aria-hidden="true"></div>
    <div class="hero-panel">
        <h1 id="hero-title">Temukan destinasi wisata yang cocok untukmu</h1>
        <form action="{{ route('destinations.index') }}" method="GET" class="searchbar">
            <label for="q">Cari Destinasi</label>
            <div class="row">
                <input type="text" id="q" name="q" class="input" placeholder="Contoh: pantai, air terjun, museum">
                <button type="submit" class="btn btn-primary">Cari</button>
            </div>
        </form>
        <nav class="chips" aria-label="Filter kategori destinasi">
            <a @class(['chip', 'active' => $selectedCategory === null]) href="{{ route('home') }}"
                @if ($selectedCategory === null) aria-current="true" @endif>Semua</a>
            @foreach ($categories as $category)
                <a @class(['chip', 'active' => $selectedCategory === $category->slug]) href="{{ route('home', ['kategori' => $category->slug]) }}"
                    @if ($selectedCategory === $category->slug) aria-current="true" @endif>{{ $category->name }}</a>
            @endforeach
        </nav>
    </div>
</section>

<section class="container home-destinations" aria-labelledby="destinations-title">
    <h2 class="section-title" id="destinations-title">Daftar Destinasi</h2>
    <div class="grid">
        @forelse ($destinations as $d)
            @include('partials.card', ['d' => $d, 'showCategory' => false])
        @empty
            <p>{{ $selectedCategory === null ? 'Belum ada destinasi.' : 'Belum ada destinasi dalam kategori ini.' }}</p>
        @endforelse
    </div>
    <p class="more"><a class="link" href="{{ route('destinations.index') }}">Lihat semua destinasi &raquo;</a></p>
</section>
@endsection
