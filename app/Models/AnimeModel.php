<?php

namespace App\Models;

use CodeIgniter\Model;

class AnimeModel extends Model
{
    protected $table = 'anime';
    protected $primaryKey = 'id';

    protected $allowedFields = ['title', 'genre', 'description'];

    protected $returnType = 'array';   // 🔥 IMPORTANT
}