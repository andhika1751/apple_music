@extends('layouts.app')

@section('content')
<div class="home-page">
    <div class="page-hd">
        <h1 class="page-title">Albums</h1>
    </div>
    <div class="section">
        <div class="card-row card-row--wrap">
            @foreach ($albums as $album)
            <div class="music-card">
                <div class="music-card-art" style="background: {{ $album['gradient'] }}">
                    <div class="card-art-overlay">
                        <button class="card-play"><i class="fa-solid fa-play"></i></button>
                    </div>
                </div>
                <p class="music-card-title">{{ $album['title'] }}</p>
                <p class="music-card-artist">{{ $album['artist'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
