<?php

namespace App\Models;

use CodeIgniter\Model;

class ReservationModel extends Model
{
    protected $table = 'reservations';
    protected $primaryKey = 'id_reservation';
    protected $allowedFields = [
        'id_client','id_chambre','id_employe',
        'date_debut','date_fin','statut'
    ];
    protected $useTimestamps = false;
    protected $returnType = 'array';
    
    protected $validationRules = [
        'id_client'=>'required|is_natural_no_zero',
        'id_chambre'=>'required|is_natural_no_zero',
        'date_debut'=>'required|valid_date',
        'date_fin'=>'required|valid_date',
        'statut'=>'permit_empty|in_list[attente,annulee,vaidee,terminee]'
    ];

    public function estDispo(int $idChambre,string $dateDebut,string $dateFin ,?int $idResrvationexclue):bool{
        $build = $this->where('id_chambre',$idChambre)
                        ->whereIn("statut",["attente","validee"])
                        ->groupStart()->where('date_debut <=', $dateFin)
                                      ->where('date_fin >=', $dateDebut)
                        ->groupEnd();
        if($idResrvationexclue !== null){
            $build->where('id_reservation !=',$idResrvationexclue);
        }
        return $build->countAllResults() === 0;
    }
}
