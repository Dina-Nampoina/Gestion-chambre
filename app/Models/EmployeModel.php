<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeModel extends Model
{
    protected $table = 'employes';
    protected $primaryKey = 'id_employe';
    protected $allowedFields = ['nom','prenom','mot_de_passe','email'];

    protected $useTimestamps = false;
    protected $returnType  = 'array';

    protected $validationRules = [
        'nom'=>'required|min_length[2]|max_length[50]',
        'prenom'=>'required|min_length[2]|max_length[50]',
        'emil'=>'required|valid_email|is_unique[employes.email]',
        'mot_de_passe'=>'required|min_length[6]'
    ];
}