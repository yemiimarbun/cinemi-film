<?php

namespace App\Controllers;

use App\Models\FilmModel;
use App\Models\GenreModel;
use CodeIgniter\HTTP\ResponseInterface;

class AdminFilmController extends BaseController
{
    public function index()
    {
        if (! $this->isAdmin()) {
            if ($this->wantsJson()) {
                return $this->forbiddenJson();
            }
            return redirect()->to(site_url('/'));
        }

        $filmModel  = new FilmModel();
        $genreModel = new GenreModel();
        $db         = \Config\Database::connect();

        $searchQuery = trim((string) $this->request->getGet('q'));
        $genres      = $genreModel->orderBy('nama_genre', 'ASC')->findAll();

        $filmModel->select('film.*');
        if ($searchQuery !== '') {
            $filmModel->groupStart()
                      ->like('film.judul', $searchQuery, 'both', null, true)
                      ->orLike('film.sinopsis', $searchQuery, 'both', null, true)
                      ->groupEnd();
        }

        $films = $filmModel->orderBy('film.id_film', 'DESC')->paginate(12);
        $pager = $filmModel->pager;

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

        if ($this->wantsJson()) {
            return $this->response->setJSON([
                'status' => 200,
                'total'  => $pager->getTotal(),
                'data'   => $films,
            ]);
        }

        return view('admin/film', [
            'films'       => $films,
            'pager'       => $pager,
            'totalFilms'  => $pager->getTotal(),
            'genres'      => $genres,
            'searchQuery' => $searchQuery,
            'currentUser' => [
                'id'       => (int) session()->get('user_id'),
                'username' => (string) session()->get('username'),
                'role'     => (string) session()->get('role'),
            ],
        ]);
    }

    public function simpan(): ResponseInterface
    {
        if (! $this->isAdmin()) {
            return $this->forbiddenJson();
        }

        $payload  = $this->getPayload();
        $judul    = trim((string) ($payload['judul'] ?? ''));
        $tahunRaw = trim((string) ($payload['tahun_rilis'] ?? ''));
        $rating   = $payload['rating'] ?? null;
        $votes    = $payload['jumlah_rating'] ?? 0;
        $sinopsis = trim((string) ($payload['sinopsis'] ?? ''));
        $genreIds = $this->normalizeGenreIds($payload['genres'] ?? $payload['genre_ids'] ?? []);

        if (mb_strlen($judul) < 2) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 400,
                'message' => 'Judul film minimal 2 karakter.',
            ]);
        }

        $tahunRilis = $this->normalizeReleaseDate($tahunRaw);
        $ratingVal  = ($rating !== null && $rating !== '') ? max(0, min(10, round((float) $rating, 1))) : null;
        $votesVal   = max(0, (int) $votes);

        $db        = \Config\Database::connect();
        $filmModel = new FilmModel();

        $maxRow    = $db->table('film')->selectMax('id_film', 'max_id')->get()->getRowArray();
        $newFilmId = ((int) ($maxRow['max_id'] ?? 0)) + 1;

        $db->transStart();

        $filmModel->insert([
            'id_film'       => $newFilmId,
            'judul'         => $judul,
            'tahun_rilis'   => $tahunRilis,
            'rating'        => $ratingVal,
            'jumlah_rating' => $votesVal,
            'sinopsis'      => $sinopsis !== '' ? $sinopsis : null,
        ]);

        if (! empty($genreIds)) {
            $batch = [];
            foreach ($genreIds as $gid) {
                $batch[] = [
                    'id_film'  => $newFilmId,
                    'id_genre' => $gid,
                ];
            }
            $db->table('film_genre')->insertBatch($batch);
        }

        $db->transComplete();

        if (! $db->transStatus()) {
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 500,
                'message' => 'Gagal menyimpan film baru ke database.',
            ]);
        }

        return $this->response->setStatusCode(201)->setJSON([
            'status'  => 201,
            'id_film' => $newFilmId,
            'message' => 'Film baru berhasil ditambahkan.',
        ]);
    }

    public function update($id = null): ResponseInterface
    {
        if (! $this->isAdmin()) {
            return $this->forbiddenJson();
        }

        $idFilm    = (int) $id;
        $filmModel = new FilmModel();
        $existing  = $filmModel->find($idFilm);

        if (! $existing) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 404,
                'message' => 'Film tidak ditemukan.',
            ]);
        }

        $payload  = $this->getPayload();
        $judul    = trim((string) ($payload['judul'] ?? ''));
        $tahunRaw = trim((string) ($payload['tahun_rilis'] ?? ''));
        $rating   = $payload['rating'] ?? null;
        $votes    = $payload['jumlah_rating'] ?? 0;
        $sinopsis = trim((string) ($payload['sinopsis'] ?? ''));
        $hasGenre = array_key_exists('genres', $payload) || array_key_exists('genre_ids', $payload);
        $genreIds = $this->normalizeGenreIds($payload['genres'] ?? $payload['genre_ids'] ?? []);

        if (mb_strlen($judul) < 2) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 400,
                'message' => 'Judul film minimal 2 karakter.',
            ]);
        }

        $tahunRilis = $this->normalizeReleaseDate($tahunRaw);
        $ratingVal  = ($rating !== null && $rating !== '') ? max(0, min(10, round((float) $rating, 1))) : null;
        $votesVal   = max(0, (int) $votes);

        $db = \Config\Database::connect();
        $db->transStart();

        $filmModel->update($idFilm, [
            'judul'         => $judul,
            'tahun_rilis'   => $tahunRilis,
            'rating'        => $ratingVal,
            'jumlah_rating' => $votesVal,
            'sinopsis'      => $sinopsis !== '' ? $sinopsis : null,
        ]);

        if ($hasGenre) {
            $db->table('film_genre')->where('id_film', $idFilm)->delete();
            if (! empty($genreIds)) {
                $batch = [];
                foreach ($genreIds as $gid) {
                    $batch[] = [
                        'id_film'  => $idFilm,
                        'id_genre' => $gid,
                    ];
                }
                $db->table('film_genre')->insertBatch($batch);
            }
        }

        $db->transComplete();

        if (! $db->transStatus()) {
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 500,
                'message' => 'Gagal memperbarui data film.',
            ]);
        }

        return $this->response->setJSON([
            'status'  => 200,
            'id_film' => $idFilm,
            'message' => 'Data film berhasil diperbarui.',
        ]);
    }

    public function hapus($id = null): ResponseInterface
    {
        if (! $this->isAdmin()) {
            return $this->forbiddenJson();
        }

        $idFilm    = (int) $id;
        $filmModel = new FilmModel();
        $existing  = $filmModel->find($idFilm);

        if (! $existing) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 404,
                'message' => 'Film tidak ditemukan.',
            ]);
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $db->table('film_genre')->where('id_film', $idFilm)->delete();
        $db->table('favorit')->where('id_film', $idFilm)->delete();
        $db->table('ulasan')->where('id_film', $idFilm)->delete();
        $filmModel->delete($idFilm);

        $db->transComplete();

        if (! $db->transStatus()) {
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 500,
                'message' => 'Gagal menghapus film.',
            ]);
        }

        return $this->response->setJSON([
            'status'  => 200,
            'message' => 'Film dan seluruh relasinya berhasil dihapus.',
        ]);
    }

    private function isAdmin(): bool
    {
        return (bool) session()->get('is_logged_in') && session()->get('role') === 'admin';
    }

    private function wantsJson(): bool
    {
        return $this->request->isAJAX()
            || str_contains($this->request->getHeaderLine('Accept'), 'application/json')
            || $this->request->getGet('format') === 'json';
    }

    private function forbiddenJson(): ResponseInterface
    {
        return $this->response->setStatusCode(403)->setJSON([
            'status'  => 403,
            'message' => 'Akses ditolak. Fitur ini khusus Admin CineMi.',
        ]);
    }

    private function getPayload(): array
    {
        $json = $this->request->getJSON(true);
        if (is_array($json)) {
            return $json;
        }

        return $this->request->getPost() ?? [];
    }

    private function normalizeReleaseDate(string $raw): ?string
    {
        if ($raw === '') {
            return null;
        }
        if (preg_match('/^\d{4}$/', $raw)) {
            return $raw . '-01-01';
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $raw)) {
            return $raw;
        }

        $ts = strtotime($raw);
        return $ts !== false ? date('Y-m-d', $ts) : null;
    }

    private function normalizeGenreIds($raw): array
    {
        if (! is_array($raw)) {
            return [];
        }

        $ids = [];
        foreach ($raw as $val) {
            $id = (int) $val;
            if ($id > 0) {
                $ids[$id] = $id;
            }
        }

        return array_values($ids);
    }
}
