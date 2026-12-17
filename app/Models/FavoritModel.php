<?php

namespace App\Models;

use CodeIgniter\Model;

class FavoritModel extends Model
{
    protected $table            = 'favorit';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useAutoIncrement = true;
    protected $allowedFields    = ['user_id', 'id_film', 'created_at'];
    protected $useTimestamps    = false;
}
