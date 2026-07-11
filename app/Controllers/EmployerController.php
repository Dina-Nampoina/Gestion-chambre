<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\EmployeModel;
use CodeIgniter\HTTP\ResponseInterface;

class EmployerController extends BaseController
{
    public function index()
    {
        
    }
    public function inscription(){
        return view('client/inscription');
    }
    public function inscrire(){
        $table = new EmployeModel();
        $data = [
            'nom'=> $this->request->getPost('nom'),
            'prenom'=> $this->request->getPost('prenom'),
            'email'=> $this->request->getPost('email')
        ];
    }
    public function connexion (){
        return view('client/connexion');
    }
    public function connecter(){

    }
}
