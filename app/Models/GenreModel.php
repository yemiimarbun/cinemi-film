<?php
namespace App\Models;

use CodeIgniter\Model;

class GenreModel extends Model
{
    protected $table = 'genre';
    protected $primaryKey = 'id_genre';
    protected $returnType = 'array';
    protected $useAutoIncrement = false;
    protected $allowedFields = ['id_genre', 'nama_genre'];
    protected $useTimestamps = false;
}