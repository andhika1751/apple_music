<?php

namespace App\Http\Controllers;

class MusicController extends Controller
{
    private array $icons = [
        'home'        => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9.5L12 3l9 6.5V20a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9.5z"/><path d="M9 21V12h6v9"/></svg>',
        'radio'       => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="12" cy="12" r="2" fill="currentColor" stroke="none"/><path d="M8.5 8.5a5 5 0 0 0 0 7"/><path d="M15.5 8.5a5 5 0 0 1 0 7"/><path d="M5.5 5.5a9.5 9.5 0 0 0 0 13"/><path d="M18.5 5.5a9.5 9.5 0 0 1 0 13"/></svg>',
        'recently'    => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 15"/></svg>',
        'artists'     => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="22"/><line x1="8" y1="22" x2="16" y2="22"/></svg>',
        'albums'      => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="2.5"/></svg>',
        'songs'       => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3" fill="currentColor" stroke="none"/><circle cx="18" cy="16" r="3" fill="currentColor" stroke="none"/></svg>',
        'itunes'      => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>',
        'allplaylists'=> '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>',
        'user'        => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
    ];

    private function navData(string $activePage = 'home'): array
    {
        return [
            'navMain' => [
                ['label' => 'Home',  'href' => route('home'),  'svg' => $this->icons['home'],  'active' => $activePage === 'home'],
                ['label' => 'Radio', 'href' => route('radio'), 'svg' => $this->icons['radio'], 'active' => $activePage === 'radio'],
            ],
            'navLibrary' => [
                ['label' => 'Recently Added', 'href' => '#',             'svg' => $this->icons['recently'],     'active' => false],
                ['label' => 'Artists',         'href' => '#',             'svg' => $this->icons['artists'],      'active' => false],
                ['label' => 'Albums',          'href' => route('albums'), 'svg' => $this->icons['albums'],       'active' => $activePage === 'albums'],
                ['label' => 'Songs',           'href' => route('songs'),  'svg' => $this->icons['songs'],        'active' => $activePage === 'songs'],
                ['label' => 'iTunes Store',    'href' => '#',             'svg' => $this->icons['itunes'],       'active' => false],
            ],
            'navPlaylists' => [
                ['label' => 'All Playlists', 'href' => '#', 'svg' => $this->icons['allplaylists'], 'active' => false],
            ],
            'userIcon' => $this->icons['user'],
        ];
    }

    public function home()
    {
        return view('pages.home', array_merge($this->navData('home'), []));
    }

    public function radio()
    {
        return view('pages.radio', $this->navData('radio'));
    }

    public function songs()
    {
        return view('pages.songs', $this->navData('songs'));
    }

    public function albums()
    {
        return view('pages.albums', $this->navData('albums'));
    }
}
