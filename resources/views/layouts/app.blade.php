<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Apple Music</title>
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="app-root">

  {{-- SIDEBAR --}}
  <aside class="sidebar">
    <div class="sidebar-titlebar">
      <div class="app-brand">
        <div style="width:24px;height:24px;background:linear-gradient(145deg,#ff3a5c,#c8003a);border-radius:6px;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 1px 4px rgba(0,0,0,.4);">
          <svg width="13" height="13" viewBox="0 0 814 1000" fill="white">
            <path d="M788.1 340.9c-5.8 4.5-108.2 62.2-108.2 190.5 0 148.4 130.3 200.9 134.2 202.2-.6 3.2-20.7 71.9-68.7 141.9-42.8 61.6-87.5 123.1-155.5 123.1s-85.5-39.5-164-39.5c-76 0-103.7 40.8-165.9 40.8s-105-57.8-155.5-127.4C46 790.7 0 663 0 541.8c0-194.3 126.4-297.5 250.8-297.5 66.1 0 121.2 43.4 162.7 43.4 39.5 0 101.1-46 176.3-46 28.5 0 130.9 2.6 198.3 99.2zm-234-181.5c31.1-36.9 53.1-88.1 53.1-139.3 0-7.1-.6-14.3-1.9-20.1-50.6 1.9-110.8 33.7-147.1 75.8-28.5 32.4-55.1 83.6-55.1 135.5 0 7.8 1.3 15.6 1.9 18.1 3.2.6 8.4 1.3 13.6 1.3 45.4 0 102.5-30.4 135.5-71.3z"/>
          </svg>
        </div>
        <span class="brand-name">Apple Music</span>
      </div>
      <button class="icon-btn"><i class="fa-solid fa-ellipsis"></i></button>
    </div>

    <div class="search-wrap">
      <div class="search-box">
        <i class="fa-solid fa-magnifying-glass search-ico"></i>
        <input type="text" class="search-inp" placeholder="Search">
      </div>
    </div>

    <nav class="nav-list">
      @foreach ($navMain as $item)
        <a href="{{ $item['href'] }}" class="nav-row {{ $item['active'] ? 'nav-row--active' : '' }}">
          <span class="nav-ico">{!! $item['svg'] !!}</span>
          <span class="nav-lbl">{{ $item['label'] }}</span>
        </a>
      @endforeach

      {{-- Library --}}
      <div class="nav-group">
        <div class="nav-group-hd">
          <span>Library</span>
          <div class="nav-group-acts">
            <button class="icon-btn"><i class="fa-solid fa-ellipsis"></i></button>
            <button class="icon-btn"><i class="fa-solid fa-chevron-up"></i></button>
          </div>
        </div>
        @foreach ($navLibrary as $item)
          <a href="{{ $item['href'] }}" class="nav-row nav-row--sub {{ $item['active'] ? 'nav-row--active' : '' }}">
            <span class="nav-ico">{!! $item['svg'] !!}</span>
            <span class="nav-lbl">{{ $item['label'] }}</span>
          </a>
        @endforeach
      </div>

      {{-- Playlists --}}
      <div class="nav-group">
        <div class="nav-group-hd">
          <span>Playlists</span>
          <div class="nav-group-acts">
            <button class="icon-btn"><i class="fa-solid fa-plus"></i></button>
            <button class="icon-btn"><i class="fa-solid fa-chevron-up"></i></button>
          </div>
        </div>
        @foreach ($navPlaylists as $item)
          <a href="#" class="nav-row nav-row--sub {{ $item['active'] ? 'nav-row--active' : '' }}">
            <span class="nav-ico">{!! $item['svg'] !!}</span>
            <span class="nav-lbl">{{ $item['label'] }}</span>
          </a>
        @endforeach
      </div>
    </nav>

    <div class="sidebar-footer">
      {{-- Sign In Popup --}}
      <div class="signin-popup" id="signinPopup">
        <div class="popup-avatar-row">
          <div class="popup-avatar">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          </div>
          <button class="popup-gear">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
          </button>
        </div>
        <div class="popup-menu">
          <button class="popup-item">View My Account</button>
          <button class="popup-item">Sign In</button>
          <button class="popup-item">Authorise Machine</button>
          <button class="popup-item">De-Authorise Machine</button>
          <div class="popup-divider"></div>
          <button class="popup-item muted">Wish List</button>
          <button class="popup-item muted">Purchased</button>
          <button class="popup-item muted">Redeem</button>
        </div>
      </div>

      <a href="#" class="nav-row" id="signinBtn">
        <span class="nav-ico">{!! $userIcon !!}</span>
        <span class="nav-lbl">Sign In</span>
      </a>
    </div>
  </aside>

  {{-- RIGHT PANEL --}}
  <div class="right-panel">

    {{-- TOPBAR --}}
    <header class="topbar">
      <div class="topbar-left">
        <button class="icon-btn tb-btn" title="Shuffle">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 3 21 3 21 8"/><line x1="4" y1="20" x2="21" y2="3"/><polyline points="21 16 21 21 16 21"/><line x1="15" y1="15" x2="21" y2="21"/><line x1="4" y1="4" x2="9" y2="9"/></svg>
        </button>
        <button class="icon-btn tb-btn" title="Previous">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor"><rect x="4" y="4.5" width="3" height="15" rx="1.2"/><path d="M19 5L9 12l10 7V5z"/></svg>
        </button>
        <button class="icon-btn tb-btn tb-play" id="playBtn">
          <svg id="playIcon" width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M5 4.5L19.5 12 5 19.5V4.5z"/></svg>
        </button>
        <button class="icon-btn tb-btn" title="Next">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor"><path d="M5 5l10 7-10 7V5z"/><rect x="17" y="4.5" width="3" height="15" rx="1.2"/></svg>
        </button>
        <button class="icon-btn tb-btn" title="Repeat">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round"><path d="M17 2l4 4-4 4"/><path d="M3 11V9a4 4 0 0 1 4-4h14"/><path d="M7 22l-4-4 4-4"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/></svg>
        </button>
      </div>

      <div class="topbar-center" id="topbarCenter">
        <div class="nowplay-art">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3" fill="currentColor" stroke="none"/><circle cx="18" cy="16" r="3" fill="currentColor" stroke="none"/></svg>
        </div>
        <div class="nowplay-apple">
          <div style="width:22px;height:22px;background:linear-gradient(145deg,#ff2d55,#c8003a);border-radius:5px;display:flex;align-items:center;justify-content:center;">
            <svg width="12" height="12" viewBox="0 0 814 1000" fill="white"><path d="M788.1 340.9c-5.8 4.5-108.2 62.2-108.2 190.5 0 148.4 130.3 200.9 134.2 202.2-.6 3.2-20.7 71.9-68.7 141.9-42.8 61.6-87.5 123.1-155.5 123.1s-85.5-39.5-164-39.5c-76 0-103.7 40.8-165.9 40.8s-105-57.8-155.5-127.4C46 790.7 0 663 0 541.8c0-194.3 126.4-297.5 250.8-297.5 66.1 0 121.2 43.4 162.7 43.4 39.5 0 101.1-46 176.3-46 28.5 0 130.9 2.6 198.3 99.2zm-234-181.5c31.1-36.9 53.1-88.1 53.1-139.3 0-7.1-.6-14.3-1.9-20.1-50.6 1.9-110.8 33.7-147.1 75.8-28.5 32.4-55.1 83.6-55.1 135.5 0 7.8 1.3 15.6 1.9 18.1 3.2.6 8.4 1.3 13.6 1.3 45.4 0 102.5-30.4 135.5-71.3z"/></svg>
          </div>
        </div>
        <div class="nowplay-progress">
          <div class="progress-track" id="progressTrack"><div class="progress-fill" id="progressFill"></div></div>
        </div>
      </div>

      <div class="topbar-right">
        <button class="icon-btn tb-btn" title="Volume">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round"><path d="M11 5L6 9H3a1 1 0 0 0-1 1v4a1 1 0 0 0 1 1h3l5 4V5z" fill="currentColor" stroke="none"/><path d="M15.54 8.46a5 5 0 0 1 0 7.07"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14"/></svg>
        </button>
        <button class="icon-btn tb-btn" title="Lyrics">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        </button>
        <button class="icon-btn tb-btn" title="Up Next">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor"><circle cx="4" cy="6" r="1.8"/><circle cx="4" cy="12" r="1.8"/><circle cx="4" cy="18" r="1.8"/><rect x="8.5" y="4.8" width="12" height="2.4" rx="1.2"/><rect x="8.5" y="10.8" width="12" height="2.4" rx="1.2"/><rect x="8.5" y="16.8" width="12" height="2.4" rx="1.2"/></svg>
        </button>
      </div>
    </header>

    <main class="page-content">
      @yield('content')
    </main>

  </div>
</div>

{{-- ===== SIGN IN MODAL ===== --}}
<div class="modal-overlay" id="signinModal">
  <div class="modal-box">
    <button class="modal-close" id="modalClose">&#x2715;</button>

    {{-- Apple logo dengan dot-dot warna-warni --}}
    <div class="modal-logo">
      <div class="modal-logo-dots">
        <svg width="120" height="120" viewBox="0 0 120 120">
          {{-- dot-dot melingkar warna-warni --}}
          @php
            $colors = ['#ff2d55','#ff6b35','#ffcc00','#34c759','#30d5c8','#007aff','#5856d6','#af52de','#ff2d55','#ff6b35','#ffcc00','#34c759'];
            $count = 40;
          @endphp
          @for($i = 0; $i < $count; $i++)
            @php
              $angle = ($i / $count) * 360;
              $rad   = deg2rad($angle);
              $r     = 44;
              $cx    = 60 + $r * cos($rad);
              $cy    = 60 + $r * sin($rad);
              $size  = 2.5 + ($i % 4) * 0.5;
              $color = $colors[$i % count($colors)];
              $opacity = 0.5 + ($i % 5) * 0.1;
            @endphp
            <circle cx="{{ round($cx,2) }}" cy="{{ round($cy,2) }}" r="{{ $size }}" fill="{{ $color }}" opacity="{{ $opacity }}"/>
          @endfor
          {{-- Apple logo di tengah --}}
          <g transform="translate(60,60) scale(0.052)">
            <path d="M788.1 340.9c-5.8 4.5-108.2 62.2-108.2 190.5 0 148.4 130.3 200.9 134.2 202.2-.6 3.2-20.7 71.9-68.7 141.9-42.8 61.6-87.5 123.1-155.5 123.1s-85.5-39.5-164-39.5c-76 0-103.7 40.8-165.9 40.8s-105-57.8-155.5-127.4C46 790.7 0 663 0 541.8c0-194.3 126.4-297.5 250.8-297.5 66.1 0 121.2 43.4 162.7 43.4 39.5 0 101.1-46 176.3-46 28.5 0 130.9 2.6 198.3 99.2zm-234-181.5c31.1-36.9 53.1-88.1 53.1-139.3 0-7.1-.6-14.3-1.9-20.1-50.6 1.9-110.8 33.7-147.1 75.8-28.5 32.4-55.1 83.6-55.1 135.5 0 7.8 1.3 15.6 1.9 18.1 3.2.6 8.4 1.3 13.6 1.3 45.4 0 102.5-30.4 135.5-71.3z" fill="white" transform="translate(-407,-500)"/>
          </g>
        </svg>
      </div>
    </div>

    <h2 class="modal-title">Sign in to your Apple Account</h2>

    <div class="modal-fields">
      <input type="text"     class="modal-input" id="emailInput"    placeholder="Email or Phone Number">
      <input type="password" class="modal-input" id="passwordInput" placeholder="Password">
    </div>

    <a href="#" class="modal-link">Forgot password?</a>
    <a href="#" class="modal-link">Create New Apple Account</a>

    <div class="modal-footer">
      <p class="modal-hint">Enter the email or phone number and password for your Apple Account.</p>
      <button class="modal-continue" id="modalContinue">Continue</button>
    </div>
  </div>
</div>

<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
