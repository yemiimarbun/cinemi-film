<?php

namespace App\Controllers;

use App\Models\FavoritModel;
use App\Models\FilmModel;
use App\Models\GenreModel;
use CodeIgniter\HTTP\ResponseInterface;

class PortalController extends BaseController
{
    public function index(): string
    {
        $filmModel  = new FilmModel();
        $genreModel = new GenreModel();
        $db         = \Config\Database::connect();

        $searchQuery   = trim((string) $this->request->getGet('q'));
        $selectedGenre = trim((string) $this->request->getGet('genre'));
        $selectedSort  = trim((string) $this->request->getGet('urut')) ?: 'terbaru';

        // Ambil semua genre untuk dropdown & filter
        $genres = $genreModel->orderBy('nama_genre', 'ASC')->findAll();

        // Query daftar film dengan pagination (12 film per halaman)
        $filmModel->select('film.*');

        if ($selectedGenre !== '') {
            $filmModel->join('film_genre', 'film_genre.id_film = film.id_film')
                      ->where('film_genre.id_genre', $selectedGenre);
        }

        if ($searchQuery !== '') {
            $filmModel->groupStart()
                      ->like('film.judul', $searchQuery, 'both', null, true)
                      ->orLike('film.sinopsis', $searchQuery, 'both', null, true)
                      ->groupEnd();
        }

        switch ($selectedSort) {
            case 'rating_tinggi':
                $filmModel->orderBy('film.rating', 'DESC');
                break;
            case 'rating_rendah':
                $filmModel->orderBy('film.rating', 'ASC');
                break;
            case 'populer':
                $filmModel->orderBy('film.jumlah_rating', 'DESC');
                break;
            case 'judul':
                $filmModel->orderBy("CASE WHEN film.judul ~ '^[A-Za-z]' THEN 0 ELSE 1 END", 'ASC', false)
                          ->orderBy('LOWER(film.judul)', 'ASC', false);
                break;
            case 'terbaru':
            default:
                $selectedSort = 'terbaru';
                $filmModel->orderBy('film.tahun_rilis', 'DESC');
                break;
        }

        $films = $filmModel->orderBy('film.id_film', 'ASC')->paginate(12);
        $pager = $filmModel->pager;

        // Ambil relasi genre hanya untuk 12 film di halaman aktif
        $filmGenresMap = [];
        if (! empty($films)) {
            $filmIds   = array_column($films, 'id_film');
            $genreRows = $db->table('film_genre')
                ->select('film_genre.id_film, genre.id_genre, genre.nama_genre')
                ->join('genre', 'genre.id_genre = film_genre.id_genre')
                ->whereIn('film_genre.id_film', $filmIds)
                ->orderBy('genre.nama_genre', 'ASC')
                ->get()
                ->getResultArray();

            foreach ($genreRows as $row) {
                $filmGenresMap[$row['id_film']][] = [
                    'id_genre'   => $row['id_genre'],
                    'nama_genre' => $row['nama_genre'],
                ];
            }
        }

        foreach ($films as &$film) {
            $film['genres'] = $filmGenresMap[$film['id_film']] ?? [];
        }
        unset($film);

        // Data dummy sementara untuk daftar artis (menunggu integrasi API artis teman)
        $artists = [
            [
                'id_aktor'     => 'AKT001',
                'nama'         => 'Sam Worthington',
                'peran'        => 'Aktor Utama',
                'negara'       => 'Australia',
                'film_populer' => 'Avatar, Clash of the Titans',
                'jumlah_film'  => 28,
                'bio'          => 'Dikenal luas lewat perannya sebagai Jake Sully dalam waralaba fiksi ilmiah Avatar.',
                'warna'        => '#0ea5e9',
            ],
            [
                'id_aktor'     => 'AKT002',
                'nama'         => 'Zoe Saldana',
                'peran'        => 'Aktris Utama',
                'negara'       => 'Amerika Serikat',
                'film_populer' => 'Avatar, Guardians of the Galaxy',
                'jumlah_film'  => 35,
                'bio'          => 'Bintang film aksi dan fiksi ilmiah yang membintangi sejumlah film box office terbesar.',
                'warna'        => '#ec4899',
            ],
            [
                'id_aktor'     => 'AKT003',
                'nama'         => 'Leonardo DiCaprio',
                'peran'        => 'Aktor Utama',
                'negara'       => 'Amerika Serikat',
                'film_populer' => 'Inception, Titanic, The Revenant',
                'jumlah_film'  => 40,
                'bio'          => 'Aktor peraih Oscar yang dikenal melalui karakter-karakter dramatis dan kompleks.',
                'warna'        => '#f59e0b',
            ],
            [
                'id_aktor'     => 'AKT004',
                'nama'         => 'Cillian Murphy',
                'peran'        => 'Aktor Utama',
                'negara'       => 'Irlandia',
                'film_populer' => 'Oppenheimer, Inception, Peaky Blinders',
                'jumlah_film'  => 32,
                'bio'          => 'Aktor karakter dengan akting intens yang sukses meraih Academy Award.',
                'warna'        => '#8b5cf6',
            ],
            [
                'id_aktor'     => 'AKT005',
                'nama'         => 'Florence Pugh',
                'peran'        => 'Aktris Utama',
                'negara'       => 'Inggris',
                'film_populer' => 'Oppenheimer, Dune: Part Two, Little Women',
                'jumlah_film'  => 22,
                'bio'          => 'Aktris muda berbakat dengan nominasi Oscar dan jangkauan peran yang luas.',
                'warna'        => '#10b981',
            ],
            [
                'id_aktor'     => 'AKT006',
                'nama'         => 'Keanu Reeves',
                'peran'        => 'Aktor Utama',
                'negara'       => 'Kanada',
                'film_populer' => 'John Wick, The Matrix, Speed',
                'jumlah_film'  => 48,
                'bio'          => 'Ikon film laga modern yang dikenal lewat dedikasi aksi dan karismanya.',
                'warna'        => '#ef4444',
            ],
            [
                'id_aktor'     => 'AKT007',
                'nama'         => 'Rebecca Ferguson',
                'peran'        => 'Aktris Pendukung',
                'negara'       => 'Swedia',
                'film_populer' => 'Dune, Mission: Impossible',
                'jumlah_film'  => 26,
                'bio'          => 'Aktris internasional yang sering tampil kuat di film thriller dan epik fiksi ilmiah.',
                'warna'        => '#6366f1',
            ],
            [
                'id_aktor'     => 'AKT008',
                'nama'         => 'Iko Uwais',
                'peran'        => 'Aktor & Koreografer',
                'negara'       => 'Indonesia',
                'film_populer' => 'The Raid, Mile 22, Expend4bles',
                'jumlah_film'  => 19,
                'bio'          => 'Bintang laga kebanggaan Indonesia yang membawa seni bela diri pencak silat ke Hollywood.',
                'warna'        => '#f97316',
            ],
        ];

        $isLoggedIn  = (bool) session()->get('is_logged_in');
        $currentUser = $isLoggedIn ? [
            'id'       => (int) session()->get('user_id'),
            'username' => (string) session()->get('username'),
            'role'     => (string) session()->get('role'),
        ] : null;

        $favoriteIds = [];
        if ($isLoggedIn && ! empty($currentUser['id'])) {
            $favoritModel = new FavoritModel();
            $favRows      = $favoritModel->select('id_film')->where('user_id', $currentUser['id'])->findAll();
            $favoriteIds  = array_map('intval', array_column($favRows, 'id_film'));
        }

        return view('portal/index', [
            'films'         => $films,
            'pager'         => $pager,
            'totalFilms'    => $pager->getTotal(),
            'genres'        => $genres,
            'artists'       => $artists,
            'searchQuery'   => $searchQuery,
            'selectedGenre' => $selectedGenre,
            'selectedSort'  => $selectedSort,
            'isLoggedIn'    => $isLoggedIn,
            'currentUser'   => $currentUser,
            'favoriteIds'   => $favoriteIds,
        ]);
    }

    /**
     * Endpoint proxy poster film agar bebas CORS di browser.
     * Mencoba iTunes Search API terlebih dahulu, lalu Wikipedia REST API sebagai fallback.
     */
    public function poster(): ResponseInterface
    {
        $title = trim((string) ($this->request->getGet('q') ?? $this->request->getGet('judul') ?? ''));
        if ($title === '') {
            return $this->response->setJSON([
                'poster' => null,
                'source' => null,
            ]);
        }

        // Bersihkan simbol (#, (, ), [, ], ²) agar pencarian API lebih akurat
        $cleanTitle = trim((string) preg_replace('/\s+/', ' ', str_replace(['#', '(', ')', '[', ']', '²'], ' ', $title)));
        if ($cleanTitle === '') {
            $cleanTitle = $title;
        }

        $client = \Config\Services::curlrequest([
            'timeout'     => 5,
            'http_errors' => false,
            'verify'      => false,
            'headers'     => [
                'User-Agent' => 'CineStarApp/1.0',
                'Accept'     => 'application/json',
            ],
        ]);

        // 1. Coba iTunes Search API
        try {
            $itunesUrl = 'https://itunes.apple.com/search?term=' . urlencode($cleanTitle) . '&media=movie&limit=1';
            $response  = $client->get($itunesUrl);

            if ($response->getStatusCode() === 200) {
                $data    = json_decode($response->getBody(), true);
                $artwork = $data['results'][0]['artworkUrl100'] ?? null;
                if (is_string($artwork) && $artwork !== '') {
                    return $this->response->setJSON([
                        'poster' => str_replace('100x100bb', '600x600bb', $artwork),
                        'source' => 'itunes',
                    ]);
                }
            }
        } catch (\Throwable $e) {
            // Lanjut ke fallback Wikipedia
        }

        // 2. Fallback: Wikipedia REST API
        $slugTitle  = str_replace(' ', '_', $cleanTitle);
        $candidates = [$slugTitle . '_(film)', $slugTitle];

        foreach ($candidates as $slug) {
            try {
                $wikiUrl  = 'https://en.wikipedia.org/api/rest_v1/page/summary/' . urlencode($slug);
                $response = $client->get($wikiUrl);

                if ($response->getStatusCode() === 200) {
                    $data   = json_decode($response->getBody(), true);
                    $poster = $data['thumbnail']['source'] ?? $data['originalimage']['source'] ?? null;
                    if (is_string($poster) && $poster !== '') {
                        return $this->response->setJSON([
                            'poster' => $poster,
                            'source' => 'wikipedia',
                        ]);
                    }
                }
            } catch (\Throwable $e) {
                continue;
            }
        }

        return $this->response->setJSON([
            'poster' => null,
            'source' => null,
        ]);
    }
}
