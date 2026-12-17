<?php

namespace App\Services;

use Config\Services;
use App\Models\TrajetModel;
use CodeIgniter\I18n\Time;

class TrajetsService
{
    private const GEOCODAGE_LINK = "https://data.geopf.fr/geocodage/search";

    private function __construct() {}

    public static function Geocodage(string $search): mixed
    {
        $client = Services::curlrequest();

        $response = $client->get(self::GEOCODAGE_LINK, [
            "query" => [
                "q" => $search,
                "autocomplete" => "0",
                "limit" => 1,
                "index" => "address",
            ],
            "http_errors" => false,
        ]);

        $status = $response->getStatusCode();
        $body = $response->getBody();

        if ($status !== 200) {
            throw new \RuntimeException("Erreur API Géocodage ($status) : $body");
        }

        return json_decode($body, true) ?? [];
    }

    public static function AdresseExiste(string $adresse): bool
    {
        $resultat = self::Geocodage($adresse);

        return !empty($resultat['features']);
    }

    public static function AjouterTrajet(
        string $depart,
        string $arrivee,
        float $latDepart,
        float $longDepart,
        float $latArrivee,
        float $longArrivee,
        Time $dateDepart,
        Time $dateArrivee,
        float $prix,
        int $places,
        int $idConducteur,
        int $idVehicule,
        int $idPref
    ): int|false {
        $model = new TrajetModel();

        return $model->ajouter([
            'lieu_depart' => $depart,
            'lieu_arrivee' => $arrivee,
            'lat_depart' => $latDepart,
            'long_depart' => $longDepart,
            'lat_arrivee' => $latArrivee,
            'long_arrivee' => $longArrivee,
            'date_heure_depart_estime' => $dateDepart->toDateTimeString(),
            'date_heure_arrivee_estime' => $dateArrivee->toDateTimeString(),
            'prix_par_place' => $prix,
            'nb_places_proposees' => $places,
            'statut_trajet' => 'planifié', // Jsp fils
            'id_conducteur' => $idConducteur,
            'id_vehicule' => $idVehicule,
            'id_pref' => $idPref,
        ]);
    }
}
