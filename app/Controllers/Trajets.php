<?php

namespace App\Controllers;

use App\Constantes\CleSession;
use App\Constantes\Notif;
use App\Constantes\Page;
use App\Models\PreferenceModel;
use App\Models\TrajetModel;
use App\Models\VehiculeModel;
use App\Services\ProfilService;
use App\Services\TrajetsService;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\I18n\Time;
use Config\Services;

/**
 * Mes trajets et proposition d'un trajet. Connexion vérifiée par le filtre.
 */
class Trajets extends BaseController
{
    protected $helpers = ['form'];

    private const REGLES = [
        'depart'        => ['label' => 'Trajets.champDepart', 'rules' => 'required|min_length[3]|max_length[' . TrajetModel::LIEU_MAX . ']'],
        'arrivee'       => ['label' => 'Trajets.champArrivee', 'rules' => 'required|min_length[3]|max_length[' . TrajetModel::LIEU_MAX . ']'],
        'date'          => ['label' => 'Trajets.champDate', 'rules' => 'required|valid_date[Y-m-d]'],
        'heure_depart'  => ['label' => 'Trajets.champHeureDepart', 'rules' => 'required|regex_match[/^\d{2}:\d{2}$/]'],
        'heure_arrivee' => ['label' => 'Trajets.champHeureArrivee', 'rules' => 'required|regex_match[/^\d{2}:\d{2}$/]'],
        'id_vehicule'   => ['label' => 'Trajets.champVehicule', 'rules' => 'required|is_natural_no_zero'],
        'places'        => ['label' => 'Trajets.champPlaces', 'rules' => 'required|is_natural_no_zero|less_than_equal_to[' . VehiculeModel::PLACES_MAX . ']'],
        'prix'          => ['label' => 'Trajets.champPrix', 'rules' => 'required|decimal|greater_than[0]|less_than[1000]'],
    ];

    private readonly ProfilService $profilService;

    public function __construct()
    {
        $this->profilService = Services::profilService();
    }

    public function index(): string
    {
        $trajets = model(TrajetModel::class)->duUtilisateur($this->idUser());
        $aVenir  = array_values(array_filter($trajets, TrajetModel::estAVenir(...)));
        $passes  = array_reverse(array_values(array_filter($trajets, static fn(array $t): bool => ! TrajetModel::estAVenir($t))));

        return view('trajets/index', [
            'titre'  => 'Mes trajets',
            'aVenir' => $aVenir,
            'passes' => $passes,
            'idUser' => $this->idUser(),
        ]);
    }

    public function nouveau(): string
    {
        $profil = $this->profilService->findById($this->idUser());

        return view('trajets/nouveau', [
            'titre'       => 'Proposer un trajet',
            'vehicules'   => $profil['vehicules'] ?? [],
            'preferences' => $profil['preferences'] ?? [],
            'sexe'        => $profil['utilisateur']['sexe'] ?? null,
        ]);
    }

    public function creer(): RedirectResponse
    {
        if (! $this->validate(self::REGLES)) {
            return $this->erreur($this->validator->getErrors());
        }

        $idUser  = $this->idUser();
        $profil  = $this->profilService->findById($idUser);
        $vehicule = $this->vehicule((int) $this->champ('id_vehicule'), $profil['vehicules'] ?? []);

        if ($vehicule === null) {
            return $this->erreur(lang('Trajets.vehiculeInconnu'));
        }
        if ((int) $this->champ('places') > (int) $vehicule['nb_places']) {
            return $this->erreur(lang('Trajets.tropDePlaces', ['max' => (int) $vehicule['nb_places']]));
        }

        $dateDepart  = Time::parse($this->champ('date') . ' ' . $this->champ('heure_depart'));
        $dateArrivee = Time::parse($this->champ('date') . ' ' . $this->champ('heure_arrivee'));

        if (! $dateDepart->isAfter(Time::now())) {
            return $this->erreur(lang('Trajets.datePassee'));
        }
        if (! $dateArrivee->isAfter($dateDepart)) {
            return $this->erreur(lang('Trajets.arriveeAvantDepart'));
        }

        try {
            $depart  = $this->geocoder($this->champ('depart'));
            $arrivee = $this->geocoder($this->champ('arrivee'));
        } catch (\RuntimeException) {
            return $this->erreur(lang('Trajets.geocodageErreur'));
        }

        foreach ([[$depart, 'depart'], [$arrivee, 'arrivee']] as [$lieu, $champ]) {
            if ($lieu === null) {
                return $this->erreur(lang('Trajets.adresseInconnue', ['adresse' => $this->champ($champ)]));
            }
        }

        $id = TrajetsService::AjouterTrajet(
            $depart['label'],
            $arrivee['label'],
            $depart['lat'],
            $depart['long'],
            $arrivee['lat'],
            $arrivee['long'],
            $dateDepart,
            $dateArrivee,
            (float) $this->champ('prix'),
            (int) $this->champ('places'),
            $idUser,
            (int) $vehicule['id_vehicule'],
            $this->preferences(($profil['utilisateur']['sexe'] ?? null) === 'F')
        );

        if ($id === false) {
            return $this->erreur(lang('Trajets.creationErreur'));
        }

        return redirect()->to(Page::TRAJETS)->with(Notif::SUCCES, lang('Trajets.cree'));
    }
    
    public function map()
    {
        return view("trajets/_map");
    }
    
    /**
     * @param array<string, string>|string $erreurs
     */
    private function erreur(array|string $erreurs): RedirectResponse
    {
        return redirect()->to(Page::TRAJET_NOUVEAU)->withInput()
            ->with(is_array($erreurs) ? Notif::ERREURS : Notif::ERREUR, $erreurs);
    }

    /**
     * Véhicule de l'utilisateur choisi dans le formulaire.
     *
     * @param array<int, array<string, mixed>> $vehicules
     *
     * @return array<string, mixed>|null
     */
    private function vehicule(int $idVehicule, array $vehicules): ?array
    {
        foreach ($vehicules as $vehicule) {
            if ((int) $vehicule['id_vehicule'] === $idVehicule) {
                return $vehicule;
            }
        }

        return null;
    }

    /**
     * Adresse normalisée et coordonnées ; null si l'adresse est inconnue.
     *
     * @return array{label: string, lat: float, long: float}|null
     */
    private function geocoder(string $adresse): ?array
    {
        $lieu = TrajetsService::Geocodage($adresse)['features'][0] ?? null;

        if (! is_array($lieu)) {
            return null;
        }

        return [
            'label' => mb_substr((string) $lieu['properties']['label'], 0, TrajetModel::LIEU_MAX),
            'lat'   => (float) $lieu['geometry']['coordinates'][1],
            'long'  => (float) $lieu['geometry']['coordinates'][0],
        ];
    }

    /**
     * Préférences cochées ; « femmes uniquement » seulement pour une conductrice.
     *
     * @return array<string, bool>
     */
    private function preferences(bool $estFemme): array
    {
        $preferences = [];

        foreach (PreferenceModel::COLONNES as $champ) {
            $preferences[$champ] = $this->champ($champ) === '1';
        }
        $preferences['femme_only'] = $preferences['femme_only'] && $estFemme;

        return $preferences;
    }

    private function idUser(): int
    {
        return (int) session(CleSession::ID_USER);
    }
}
