<?php
namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;

class Film extends ResourceController
{
    protected $modelName = 'App\Models\FilmModel';
    protected $format = 'json';

    // ============================================
    // GET /api/film (opsional: ?q=avatar)
    // ============================================
    public function index()
    {
        $q = $this->request->getGet('q');
        if ($q) {
            $this->model->like('judul', $q, 'both', null, true);
        }
        $data = $this->model->orderBy('id_film', 'ASC')->findAll();
        return $this->respond([
            'status' => 200,
            'message' => 'Daftar film',
            'total' => count($data),
            'data' => $data,
        ]);
    }

    // ============================================
    // GET /api/film/{id}
    // ============================================
    public function show($id = null)
    {
        $data = $this->model->find($id);
        if (! $data) {
            return $this->failNotFound("Film dengan id {$id} tidak ditemukan.");
        }
        return $this->respond([
            'status' => 200,
            'message' => 'Detail film',
            'data' => $data,
        ]);
    }

    // ============================================
    // GET /api/film/{id}/genre
    // ============================================
    public function genre($id = null)
    {
        $db = \Config\Database::connect();
        $genre = $db->table('film_genre')
            ->select('genre.id_genre, genre.nama_genre')
            ->join('genre', 'genre.id_genre = film_genre.id_genre')
            ->where('film_genre.id_film', $id)
            ->get()->getResultArray();

        return $this->respond([
            'status' => 200,
            'film_id' => $id,
            'total' => count($genre),
            'data' => $genre,
        ]);
    }

    // ============================================
    // GET /api/film/{id}/lengkap
    // ⭐ INTEGRASI: Film + Genre + Aktor (dari API teman)
    // ============================================
    public function lengkap($id = null)
    {
        // 1. Ambil data film dari DB sendiri
        $film = $this->model->find($id);
        if (! $film) {
            return $this->failNotFound("Film dengan id {$id} tidak ditemukan.");
        }

        // 2. Ambil genre dari DB sendiri
        $db = \Config\Database::connect();
        $genre = $db->table('film_genre')
            ->select('genre.id_genre, genre.nama_genre')
            ->join('genre', 'genre.id_genre = film_genre.id_genre')
            ->where('film_genre.id_film', $id)
            ->get()->getResultArray();

        // 3. Panggil API teman (port 8081) untuk ambil aktor
        $client = \Config\Services::curlrequest();
        $aktor = [];
        $api_teman_status = 'OK';

        try {
            $response = $client->get(
                "http://192.168.1.23:8081/api/aktor?film_id=" . $id,
                ['timeout' => 5]
            );
            $result = json_decode($response->getBody(), true);
            $aktor = $result['data'] ?? [];
        } catch (\Exception $e) {
            $api_teman_status = 'ERROR: ' . $e->getMessage();
            $aktor = [];
        }

        // 4. Gabungkan semua
        return $this->respond([
            'status' => 200,
            'message' => 'Detail film lengkap',
            'api_teman_status' => $api_teman_status,
            'film' => $film,
            'genre' => $genre,
            'aktor' => $aktor,
        ]);
    }
}