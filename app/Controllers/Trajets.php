<?php

namespace App\Controllers;

use App\Models\TrajetModel;
use App\Services\TrajetsService;
use \CodeIgniter\I18n\Time;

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
            'depart' => 'min_length[3]|max_length[150]|required',
            'arrivee' => 'min_length[3]|max_length[150]|required',
            'date' => 'required',
            'heure_depart' => 'required',
            'heure_arrivee' => 'required',
            'places' => 'greater_than[1]|required',
            'price' => 'greater_than[0]|required'
        ];

        if (!$this->validate($donnees))
        {
            return $this->index();
        }

        $depart = $this->request->getPost('depart');
        $arrivee = $this->request->getPost('arrivee');

        $geoDepart = TrajetsService::Geocodage($depart);
        $geoArrivee = TrajetsService::Geocodage($arrivee);

        if (empty($geoDepart['features']) || empty($geoArrivee['features']))
        {
            return $this->index();
        }

        $departNormalise = $geoDepart['features'][0]['properties']['label'];
        $arriveeNormalisee = $geoArrivee['features'][0]['properties']['label'];
        $coordDepart = $geoDepart['features'][0]['geometry']['coordinates'];
        $coordArrivee = $geoArrivee['features'][0]['geometry']['coordinates'];

        $date = $this->request->getPost('date');

        $dateDepart = Time::parse($date . ' ' . $this->request->getPost('heure_depart'));
        $dateArrivee = Time::parse($date . ' ' . $this->request->getPost('heure_arrivee'));

        $id = TrajetsService::AjouterTrajet(
            $departNormalise,
            $arriveeNormalisee,
            (float) $coordDepart[1],
            (float) $coordDepart[0],
            (float) $coordArrivee[1],
            (float) $coordArrivee[0],
            $dateDepart,
            $dateArrivee,
            (float) $this->request->getPost('price'),
            (int) $this->request->getPost('places'),
            // AHHHHHHHHHH
            1,
            1,
            1
        );

        if ($id === false)
        {
            return $this->index();
        }

        return redirect()->to('/trajets')->with('success', 'Trajet ajouté !');
    }
}
