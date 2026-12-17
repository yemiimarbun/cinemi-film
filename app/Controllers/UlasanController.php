<?php

namespace App\Controllers;

use App\Models\FilmModel;
use App\Models\UlasanModel;
use CodeIgniter\HTTP\ResponseInterface;

class UlasanController extends BaseController
{
    public function index($idFilm = null): ResponseInterface
    {
        $idFilm = (int) $idFilm;
        if ($idFilm <= 0) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 400,
                'message' => 'ID film tidak valid.',
            ]);
        }

        $db          = \Config\Database::connect();
        $currentUser = $this->getLoggedInUserId();

        $rows = $db->table('ulasan')
            ->select('ulasan.id, ulasan.user_id, ulasan.id_film, ulasan.rating, ulasan.komentar, ulasan.created_at, users.username')
            ->join('users', 'users.id = ulasan.user_id')
            ->where('ulasan.id_film', $idFilm)
            ->orderBy('ulasan.created_at', 'DESC')
            ->get()
            ->getResultArray();

        $total    = count($rows);
        $sum      = 0;
        $myReview = null;

        foreach ($rows as &$row) {
            $row['id']      = (int) $row['id'];
            $row['user_id'] = (int) $row['user_id'];
            $row['id_film'] = (int) $row['id_film'];
            $row['rating']  = (int) $row['rating'];
            $row['is_mine'] = $currentUser !== null && $row['user_id'] === $currentUser;
            $sum += $row['rating'];

            if ($row['is_mine']) {
                $myReview = $row;
            }
        }
        unset($row);

        $average = $total > 0 ? round($sum / $total, 1) : 0;

        return $this->response->setJSON([
            'status'         => 200,
            'id_film'        => $idFilm,
            'total'          => $total,
            'average_rating' => $average,
            'my_review'      => $myReview,
            'data'           => $rows,
        ]);
    }

    public function simpan(): ResponseInterface
    {
        $userId = $this->getLoggedInUserId();
        if ($userId === null) {
            return $this->response->setStatusCode(401)->setJSON([
                'status'  => 401,
                'message' => 'Silakan masuk terlebih dahulu untuk mengirim ulasan.',
            ]);
        }

        $json     = $this->request->getJSON(true);
        $idFilm   = (int) ($json['id_film'] ?? $this->request->getPost('id_film') ?? 0);
        $rating   = (int) ($json['rating'] ?? $this->request->getPost('rating') ?? 0);
        $komentar = trim((string) ($json['komentar'] ?? $this->request->getPost('komentar') ?? ''));

        if ($idFilm <= 0) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 400,
                'message' => 'ID film tidak valid.',
            ]);
        }

        if ($rating < 1 || $rating > 5) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 400,
                'message' => 'Rating harus antara 1 sampai 5 bintang.',
            ]);
        }

        if ($komentar === '') {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 400,
                'message' => 'Komentar ulasan tidak boleh kosong.',
            ]);
        }

        $filmModel = new FilmModel();
        if (! $filmModel->find($idFilm)) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 404,
                'message' => 'Film tidak ditemukan.',
            ]);
        }

        $ulasanModel = new UlasanModel();
        $existing    = $ulasanModel
            ->where('user_id', $userId)
            ->where('id_film', $idFilm)
            ->first();

        $now = date('Y-m-d H:i:s');

        if ($existing) {
            $ulasanModel->update($existing['id'], [
                'rating'     => $rating,
                'komentar'   => $komentar,
                'created_at' => $now,
            ]);

            return $this->response->setJSON([
                'status'  => 200,
                'action'  => 'updated',
                'message' => 'Ulasan Anda berhasil diperbarui.',
            ]);
        }

        $ulasanModel->insert([
            'user_id'    => $userId,
            'id_film'    => $idFilm,
            'rating'     => $rating,
            'komentar'   => $komentar,
            'created_at' => $now,
        ]);

        return $this->response->setStatusCode(201)->setJSON([
            'status'  => 201,
            'action'  => 'created',
            'message' => 'Ulasan Anda berhasil disimpan.',
        ]);
    }

    public function hapus($id = null): ResponseInterface
    {
        $userId = $this->getLoggedInUserId();
        if ($userId === null) {
            return $this->response->setStatusCode(401)->setJSON([
                'status'  => 401,
                'message' => 'Silakan masuk terlebih dahulu.',
            ]);
        }

        $ulasanId = (int) $id;
        if ($ulasanId <= 0) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 400,
                'message' => 'ID ulasan tidak valid.',
            ]);
        }

        $ulasanModel = new UlasanModel();
        $ulasan      = $ulasanModel->find($ulasanId);

        if (! $ulasan) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 404,
                'message' => 'Ulasan tidak ditemukan.',
            ]);
        }

        if ((int) $ulasan['user_id'] !== $userId) {
            return $this->response->setStatusCode(403)->setJSON([
                'status'  => 403,
                'message' => 'Anda tidak berhak menghapus ulasan pengguna lain.',
            ]);
        }

        $ulasanModel->delete($ulasanId);

        return $this->response->setJSON([
            'status'  => 200,
            'message' => 'Ulasan berhasil dihapus.',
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
