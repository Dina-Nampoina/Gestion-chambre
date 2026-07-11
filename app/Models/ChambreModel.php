<?php

namespace App\Models;

use CodeIgniter\Model;

class ChambreModel extends Model
{
    protected $table  = 'chambres';
    protected $primaryKey = 'id_chambre';
    protected $allowedFields = ['numero','type','prix','capacite','statut_actuel'];

    protected $useTimestamps = false;
    protected $returnType  = 'array';
    
    protected $validationRules = [
        'numero'=>'required|is_unique[chambres.numero]',
        'type'=>'required',
        'prix'=>'required|decimal|greater_than[0]',
        'capacite'=>'required|is_natural_no_zero',
        'statut_actuel'=>'permit_empty|in_list[libre,occupee,mintennce]'
    ];
}
