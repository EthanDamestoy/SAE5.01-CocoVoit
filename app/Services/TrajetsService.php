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
    public const GEOCODAGE_LINK = "https://data.geopf.fr/geocodage/search";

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

    /**
     * Enregistre un trajet par créneau, tous ou aucun ; nombre de trajets créés, false en cas d'échec.
     *
     * @param list<array{0: Time, 1: Time}> $creneaux     départ et arrivée de chaque trajet
     * @param array<string, bool>           $preferences colonnes de la table preference
     */
    public static function AjouterTrajets(
        string $depart,
        string $arrivee,
        float $latDepart,
        float $longDepart,
        float $latArrivee,
        float $longArrivee,
        array $creneaux,
        float $prix,
        int $places,
        int $idConducteur,
        int $idVehicule,
        array $preferences
    ): int|false {
        $db = Database::connect();
        $db->transStart();

        foreach ($creneaux as [$dateDepart, $dateArrivee]) {
            $id = self::AjouterTrajet(
                $depart,
                $arrivee,
                $latDepart,
                $longDepart,
                $latArrivee,
                $longArrivee,
                $dateDepart,
                $dateArrivee,
                $prix,
                $places,
                $idConducteur,
                $idVehicule,
                $preferences
            );
            if ($id === false) {
                $db->transRollback();

                return false;
            }
        }

        $db->transComplete();

        return $db->transStatus() ? count($creneaux) : false;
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
