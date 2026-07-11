<?php

namespace App\Models;

use CodeIgniter\Model;

class ClientModel extends Model
{
    protected $table = 'clients';
    protected $primaryKey = 'id_client';
    protected $allowedFields = ['nom','prenom','email','mot_de_passe'];

    protected $useTimestamps = false;
    protected $returnType = 'array';

    protected $validationRules = [
        'nom'=>'required|min_length[2]|max_length[50]',
        'prenom'=>'required|min_length[2]|max_length[50]',
        'email'=>'required|valid_email|is_unique[clients.email]',
        'mot_de_passe'=>'required|min_length[6]'
    ];
}
