@extends('layouts.app')

@section('content')
<div class="home-page">
    <div class="page-hd">
        <h1 class="page-title">Songs</h1>
    </div>
    <div class="section">
        <div class="song-list">
            @foreach ($songs as $i => $song)
            <div class="song-row" data-id="{{ $i }}">
                <span class="song-num">{{ $i + 1 }}</span>
                <div class="song-art" style="background: {{ $song['gradient'] }}"></div>
                <div class="song-info">
                    <span class="song-name">{{ $song['title'] }}</span>
                    <span class="song-artist">{{ $song['artist'] }}</span>
                </div>
                <span class="song-dur">{{ $song['duration'] }}</span>
                <button class="icon-btn song-more"><i class="fa-solid fa-ellipsis"></i></button>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
