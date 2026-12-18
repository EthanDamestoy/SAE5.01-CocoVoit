<?php

namespace App\Services;

use App\Constantes\StatutTrajet;
use App\Models\PreferenceModel;
use App\Models\TrajetModel;
use CodeIgniter\I18n\Time;
use Config\Database;
use Config\Services;

class TrajetsService
{
    private const GEOCODAGE_API_LINK = "https://data.geopf.fr/geocodage/search";
    
    // * => représente les coordonnées
    private const OSRM_API_LINK = "http://router.project-osrm.org/route/v1/car/*";

    private function __construct() {}

    public static function Geocodage(string $search): mixed
    {
        $client = Services::curlrequest();

        $response = $client->get(self::GEOCODAGE_API_LINK, [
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
    
    public static function GetPath(float $xDepart, float $yDepart, float $xArrivee, float $yArrivee)
    {
        $client = Services::curlrequest();
        $request = str_replace('*', $xDepart . ',' . $yDepart . ';' . $xArrivee . ',' . $yArrivee, self::OSRM_API_LINK);
        
        $response = $client->get($request);

        $status = $response->getStatusCode();
        $body = $response->getBody();

        if ($status !== 200) {
            throw new \RuntimeException("Erreur API Géocodage ($status) : $body");
        }
        var_dump($request);
        var_dump($body);
        die();

        return json_decode($body, true) ?? [];
    }

    /**
     * Enregistre le trajet et ses préférences ; false en cas d'échec.
     *
     * @param array<string, bool> $preferences colonnes de la table preference
     */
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
        array $preferences
    ): int|false {
        $db = Database::connect();
        $db->transStart();

        $idPref = (new PreferenceModel())->insert($preferences);

        $idTrajet = (new TrajetModel())->ajouter([
            'lieu_depart' => $depart,
            'lieu_arrivee' => $arrivee,
            'lat_depart' => $latDepart,
            'long_depart' => $longDepart,
            'lat_arrivee' => $latArrivee,
            'long_arrivee' => $longArrivee,
            'date_heure_depart_estime' => $dateDepart,
            'date_heure_arrivee_estime' => $dateArrivee,
            'prix_par_place' => $prix,
            'nb_places_proposees' => $places,
            'statut_trajet' => StatutTrajet::A_VENIR,
            'id_conducteur' => $idConducteur,
            'id_vehicule' => $idVehicule,
            'id_pref' => $idPref,
        ]);

        $db->transComplete();

        return $db->transStatus() && is_numeric($idTrajet) ? (int) $idTrajet : false;
    }
}
