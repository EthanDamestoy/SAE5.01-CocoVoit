<?php

namespace App\Controllers;

use App\Models\TrajetModel;

class Trajets extends BaseController
{
    private TrajetModel $trajetModel;
    
    public function __construct()
    {
        $this->trajetModel = new TrajetModel();
        
        helper('form');
    }
    
    public function index(): string
    {
        return view('trajets/creation', [
            "prefs" => [
                "aime_discuter" => "Aime discuter",
                "aime_musique" => "Musique",
                "non_fumeur" => "Non fumeur",
                "animaux_accept" => "Animaux acceptés",
                "bagage_moyen" => "Bagage moyen",
                "climatisation" => "Climatisation",
                "max_2h" => "Max. 2h à l'arrière",
                "acces_pmr" => "Accessible PMR",
            ]
        ]);
    }
    
    public function validateTrajet()
    {
        $donnees = [
            'depart' => 'required',
            'arrivee' => 'required',
            'date' => 'required',
            'heure_depart' => 'required',
            'heure_arrivee' => 'required',
            'places' => 'greater_than[1]|required',
            'price' => 'greater_than[0]|required'
        ];
        
        if ($this->validate($donnees))
        {
            var_dump($this->request->getPost());
            // $this->trajetModel->creerTrajet();
        }
    }
}
