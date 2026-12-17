<?php
namespace App\Models;

use CodeIgniter\Model;

class FilmModel extends Model
{
    protected $table = 'film';
    protected $primaryKey = 'id_film';
    protected $returnType = 'array';
    protected $useAutoIncrement = false;
    protected $allowedFields = ['id_film', 'judul', 'tahun_rilis', 'rating', 'jumlah_rating', 'sinopsis'];
    protected $useTimestamps = false;

    protected $validationRules = [
        'judul' => 'required|min_length[3]',
    ];
}