<?php

namespace App\Controllers;

use App\Libraries\ArtisSyncService;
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
            $escapedLike  = $db->escapeLikeString($searchQuery);
            $containsExpr = $db->escape('%' . $escapedLike . '%');
            $prefixExpr   = $db->escape($escapedLike . '%');

            $filmModel->where('film.judul ILIKE ' . $containsExpr . " ESCAPE '!'", null, false)
                      ->orderBy('CASE WHEN film.judul ILIKE ' . $prefixExpr . " ESCAPE '!' THEN 0 ELSE 1 END", 'ASC', false);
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

        // Ambil daftar artis asli dari API Artis teman (fallback rapi jika offline)
        [$artists, $artistsApiOnline] = $this->fetchTopArtists();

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
            'genres'           => $genres,
            'searchQuery'      => $searchQuery,
            'selectedGenre'    => $selectedGenre,
            'selectedSort'     => $selectedSort,
            'artists'          => $artists,
            'artistsApiOnline' => $artistsApiOnline,
            'isLoggedIn'       => $isLoggedIn,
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

        $cache    = \Config\Services::cache();
        $cacheKey = 'poster_' . md5(mb_strtolower($cleanTitle));
        $cached   = $cache->get($cacheKey);
        if (is_array($cached) && ! empty($cached['poster'])) {
            return $this->response->setJSON([
                'poster' => $cached['poster'],
                'source' => $cached['source'] ?? 'cache',
                'cached' => true,
            ]);
        }

        $client = \Config\Services::curlrequest([
            'timeout'         => 3,
            'connect_timeout' => 2,
            'http_errors'     => false,
            'verify'          => false,
            'headers'         => [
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
                    $posterUrl = str_replace('100x100bb', '600x600bb', $artwork);
                    $cache->save($cacheKey, [
                        'poster' => $posterUrl,
                        'source' => 'itunes',
                    ], 2592000);

                    return $this->response->setJSON([
                        'poster' => $posterUrl,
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
                        $cache->save($cacheKey, [
                            'poster' => $poster,
                            'source' => 'wikipedia',
                        ], 2592000);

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

    /**
     * Endpoint proxy cast per film dari API Artis teman (dengan fallback cache permanen).
     */
    public function cast($idFilm = null): ResponseInterface
    {
        $idFilm = (int) $idFilm;
        if ($idFilm <= 0) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'     => 400,
                'api_online' => false,
                'cast'       => [],
                'message'    => 'ID film tidak valid.',
            ]);
        }

        $service = new ArtisSyncService();
        $result  = $service->getFilmCast($idFilm);

        return $this->response->setJSON([
            'status'     => 200,
            'api_online' => $result['api_online'],
            'from_cache' => $result['from_cache'],
            'id_film'    => $idFilm,
            'total_cast' => $result['total_cast'],
            'cast'       => $result['cast'],
        ]);
    }

    /**
     * Endpoint proxy filmografi artis dari API Artis teman, dicocokkan dengan tabel film lokal.
     */
    public function artisFilm($idAktor = null): ResponseInterface
    {
        $idAktor = (int) $idAktor;
        if ($idAktor <= 0) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'     => 400,
                'api_online' => false,
                'films'      => [],
                'message'    => 'ID artis tidak valid.',
            ]);
        }

        $service = new ArtisSyncService();
        $result  = $service->getArtisFilmsRaw($idAktor);

        if (! $result['api_online']) {
            return $this->response->setJSON([
                'status'     => 200,
                'api_online' => false,
                'id_aktor'   => $idAktor,
                'total'      => 0,
                'films'      => [],
            ]);
        }

        $apiRows = $result['rows'];
        if (empty($apiRows)) {
            return $this->response->setJSON([
                'status'     => 200,
                'api_online' => true,
                'from_cache' => $result['from_cache'],
                'id_aktor'   => $idAktor,
                'total'      => 0,
                'films'      => [],
            ]);
        }

        try {
            $roleByFilmId = [];
            $filmIds      = [];
            foreach ($apiRows as $row) {
                $fid = (int) ($row['id_film'] ?? 0);
                if ($fid <= 0) {
                    continue;
                }
                $filmIds[$fid] = $fid;
                if (! isset($roleByFilmId[$fid])) {
                    $roleByFilmId[$fid] = trim((string) ($row['peran'] ?? ''));
                }
            }

            if (empty($filmIds)) {
                return $this->response->setJSON([
                    'status'     => 200,
                    'api_online' => true,
                    'from_cache' => $result['from_cache'],
                    'id_aktor'   => $idAktor,
                    'total'      => 0,
                    'films'      => [],
                ]);
            }

            $filmModel  = new FilmModel();
            $localFilms = $filmModel
                ->select('id_film, judul, tahun_rilis, rating, jumlah_rating, sinopsis')
                ->whereIn('id_film', array_values($filmIds))
                ->orderBy('tahun_rilis', 'DESC')
                ->findAll();

            $merged = [];
            foreach ($localFilms as $film) {
                $fid      = (int) $film['id_film'];
                $merged[] = [
                    'id_film'       => $fid,
                    'judul'         => $film['judul'],
                    'tahun_rilis'   => $film['tahun_rilis'],
                    'rating'        => $film['rating'],
                    'jumlah_rating' => $film['jumlah_rating'],
                    'peran'         => $roleByFilmId[$fid] ?? '',
                ];
            }

            return $this->response->setJSON([
                'status'     => 200,
                'api_online' => true,
                'from_cache' => $result['from_cache'],
                'id_aktor'   => $idAktor,
                'total'      => count($merged),
                'films'      => $merged,
            ]);
        } catch (\Throwable $e) {
            return $this->response->setJSON([
                'status'     => 200,
                'api_online' => false,
                'id_aktor'   => $idAktor,
                'total'      => 0,
                'films'      => [],
            ]);
        }
    }

    /**
     * Ambil daftar artis teratas dari API teman dengan fallback cache permanen.
     *
     * @return array{0: array<int, array<string, mixed>>, 1: bool}
     */
    private function fetchTopArtists(): array
    {
        $service = new ArtisSyncService();
        $result  = $service->getTopArtists();

        return [$result['artists'], $result['api_online']];
    }
}
