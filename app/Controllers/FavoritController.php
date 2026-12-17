<?php

namespace App\Controllers;

use App\Models\FavoritModel;
use App\Models\FilmModel;
use CodeIgniter\HTTP\ResponseInterface;

class FavoritController extends BaseController
{
    public function index(): ResponseInterface
    {
        $userId = $this->getLoggedInUserId();
        if ($userId === null) {
            return $this->response->setStatusCode(401)->setJSON([
                'status'  => 401,
                'message' => 'Silakan login terlebih dahulu untuk melihat daftar favorit.',
            ]);
        }

        $db    = \Config\Database::connect();
        $items = $db->table('favorit')
            ->select('favorit.id AS favorit_id, favorit.created_at, film.*')
            ->join('film', 'film.id_film = favorit.id_film')
            ->where('favorit.user_id', $userId)
            ->orderBy('favorit.created_at', 'DESC')
            ->get()
            ->getResultArray();

        // Lampirkan genre untuk setiap film favorit
        if (! empty($items)) {
            $filmIds   = array_column($items, 'id_film');
            $genreRows = $db->table('film_genre')
                ->select('film_genre.id_film, genre.id_genre, genre.nama_genre')
                ->join('genre', 'genre.id_genre = film_genre.id_genre')
                ->whereIn('film_genre.id_film', $filmIds)
                ->orderBy('genre.nama_genre', 'ASC')
                ->get()
                ->getResultArray();

            $genreMap = [];
            foreach ($genreRows as $row) {
                $genreMap[$row['id_film']][] = $row['nama_genre'];
            }

            foreach ($items as &$item) {
                $item['genres'] = $genreMap[$item['id_film']] ?? [];
            }
            unset($item);
        }

        return $this->response->setJSON([
            'status' => 200,
            'total'  => count($items),
            'data'   => $items,
        ]);
    }

    public function toggle(): ResponseInterface
    {
        $userId = $this->getLoggedInUserId();
        if ($userId === null) {
            return $this->response->setStatusCode(401)->setJSON([
                'status'  => 401,
                'message' => 'Silakan login terlebih dahulu untuk menyimpan favorit.',
            ]);
        }

        $json   = $this->request->getJSON(true);
        $idFilm = (int) ($json['id_film'] ?? $this->request->getPost('id_film') ?? 0);

        if ($idFilm <= 0) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 400,
                'message' => 'ID film tidak valid.',
            ]);
        }

        $filmModel = new FilmModel();
        if (! $filmModel->find($idFilm)) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 404,
                'message' => 'Film tidak ditemukan.',
            ]);
        }

        $favoritModel = new FavoritModel();
        $existing     = $favoritModel
            ->where('user_id', $userId)
            ->where('id_film', $idFilm)
            ->first();

        if ($existing) {
            $favoritModel->delete($existing['id']);
            $totalFavorit = $favoritModel->where('user_id', $userId)->countAllResults();

            return $this->response->setJSON([
                'status'        => 200,
                'action'        => 'removed',
                'is_favorit'    => false,
                'total_favorit' => $totalFavorit,
                'message'       => 'Film dihapus dari Favorit Saya.',
            ]);
        }

        $favoritModel->insert([
            'user_id'    => $userId,
            'id_film'    => $idFilm,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        $totalFavorit = $favoritModel->where('user_id', $userId)->countAllResults();

        return $this->response->setStatusCode(201)->setJSON([
            'status'        => 201,
            'action'        => 'added',
            'is_favorit'    => true,
            'total_favorit' => $totalFavorit,
            'message'       => 'Film ditambahkan ke Favorit Saya.',
        ]);
    }

    public function hapus($idFilm = null): ResponseInterface
    {
        $userId = $this->getLoggedInUserId();
        if ($userId === null) {
            return $this->response->setStatusCode(401)->setJSON([
                'status'  => 401,
                'message' => 'Silakan login terlebih dahulu.',
            ]);
        }

        $idFilm = (int) $idFilm;
        if ($idFilm <= 0) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 400,
                'message' => 'ID film tidak valid.',
            ]);
        }

        $favoritModel = new FavoritModel();
        $favoritModel
            ->where('user_id', $userId)
            ->where('id_film', $idFilm)
            ->delete();

        $totalFavorit = $favoritModel->where('user_id', $userId)->countAllResults();

        return $this->response->setJSON([
            'status'        => 200,
            'total_favorit' => $totalFavorit,
            'message'       => 'Film dihapus dari Favorit Saya.',
        ]);
    }

    private function getLoggedInUserId(): ?int
    {
        if (! session()->get('is_logged_in')) {
            return null;
        }

        $userId = (int) session()->get('user_id');
        return $userId > 0 ? $userId : null;
    }
}
