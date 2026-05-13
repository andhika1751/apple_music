@extends('layouts.app')

@section('content')
<div class="home-page">
    <div class="page-hd">
        <h1 class="page-title">Radio</h1>
    </div>

    <div class="section">
        <div class="section-hd">
            <h2 class="section-title">Apple Music Radio</h2>
        </div>
        <div class="card-row">
            @foreach ($stations as $station)
            <div class="music-card">
                <div class="music-card-art" style="background: {{ $station['gradient'] }}">
                    <div class="card-art-overlay">
                        <button class="card-play"><i class="fa-solid fa-play"></i></button>
                    </div>
                    @if($station['live'])
                        <span class="live-badge">LIVE</span>
                    @endif
                </div>
                <p class="music-card-title">{{ $station['name'] }}</p>
                <p class="music-card-artist">{{ $station['genre'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
