<?php

use App\Constantes\Notif;
use App\Models\PreferenceModel;
use App\Models\UtilisateurModel;
use CodeIgniter\HTTP\Response;
use CodeIgniter\HTTP\URI;
use CodeIgniter\I18n\Time;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use CodeIgniter\Test\Mock\MockCURLRequest;
use CodeIgniter\Test\TestResponse;
use Config\App;
use Config\Services;

/**
 * Mes trajets et proposition d'un trajet.
 *
 * @internal
 */
final class TrajetsTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';

    private int $conductrice;
    private int $passager;
    private int $vehicule;

    protected function setUp(): void
    {
        parent::setUp();

        Time::setTestNow('2030-01-01 12:00:00');

        $this->conductrice = $this->creerUtilisateur('Camille', 'F');
        $this->passager    = $this->creerUtilisateur('Paul', 'M');
        $this->vehicule    = $this->creerVehicule($this->conductrice, 4);
    }

    protected function tearDown(): void
    {
        Time::setTestNow();
        Services::reset();

        parent::tearDown();
    }

    public function testInaccessibleSansConnexion(): void
    {
        foreach (['trajets', 'trajets/nouveau'] as $chemin) {
            $this->withSession([])->get($chemin)->assertRedirectTo('connexion');
        }
    }

    public function testMesTrajets(): void
    {
        $trajet = $this->creerTrajet(['lieu_depart' => 'Gare du Havre']);
        $this->reserver($this->passager, $trajet, 'en_attente');
        $this->creerTrajet(['lieu_depart' => 'Ancien trajet', 'date_heure_depart_estime' => '2029-06-01 08:00:00']);

        $page = $this->ouvrir($this->conductrice, 'trajets');
        $page->assertSee('Gare du Havre');
        $page->assertSee('Conducteur');
        $page->assertSee('Ancien trajet');
        $page->assertSee('Passés et annulés');

        $page = $this->ouvrir($this->passager, 'trajets');
        $page->assertSee('Gare du Havre');
        $page->assertSee('Réservation en attente');
        $page->assertDontSee('Ancien trajet');
    }

    public function testFormulaireSansVehicule(): void
    {
        $this->ouvrir($this->passager, 'trajets/nouveau')->assertSee("Ajoute d'abord un véhicule");
        $this->ouvrir($this->conductrice, 'trajets/nouveau')->assertSee('Renault Clio');
    }

    public function testProposerUnTrajet(): void
    {
        $this->simulerGeocodage('Gare, 76600 Le Havre');

        $reponse = $this->proposer($this->conductrice, ['femme_only' => '1', 'velo' => '1', 'trajet_regulier' => '1']);
        $reponse->assertRedirectTo('trajets');
        $reponse->assertSessionHas(Notif::SUCCES);

        $trajet = $this->db->table('trajet')->where('id_conducteur', $this->conductrice)->get()->getRowArray();
        $this->assertSame('Gare, 76600 Le Havre', $trajet['lieu_depart']);
        $this->assertSame('a_venir', $trajet['statut_trajet']);
        $this->assertSame('2030-01-05 08:00:00', $trajet['date_heure_depart_estime']);
        $this->seeInDatabase('preference', [
            'id_pref' => $trajet['id_pref'], 'femme_only' => true, 'velo' => true, 'pmr' => false, 'trajet_regulier' => false,
        ]);
    }

    public function testProposerUnTrajetRegulier(): void
    {
        $this->simulerGeocodage('Gare, 76600 Le Havre');

        $reponse = $this->proposer($this->conductrice, [
            'regulier' => '1',
            'date'     => '',
            'dates'    => ['2030-01-08', '2030-01-06', '2030-01-06', '2030-01-07'],
        ]);
        $reponse->assertRedirectTo('trajets');
        $reponse->assertSessionHas(Notif::SUCCES);

        $trajets = $this->db->table('trajet t')->join('preference p', 'p.id_pref = t.id_pref')
            ->where('t.id_conducteur', $this->conductrice)->orderBy('t.date_heure_depart_estime')->get()->getResultArray();
        $this->assertSame(
            ['2030-01-06 08:00:00', '2030-01-07 08:00:00', '2030-01-08 08:00:00'],
            array_column($trajets, 'date_heure_depart_estime')
        );
        $this->assertCount(3, array_unique(array_column($trajets, 'id_pref')));
        $this->assertSame(['t'], array_values(array_unique(array_map('strval', array_column($trajets, 'trajet_regulier')))));
    }

    public function testTrajetRegulierRefuseLesDatesInvalides(): void
    {
        $this->simulerGeocodage('Gare, 76600 Le Havre');

        foreach ([[], ['2030-01-06', 'pas une date'], ['2029-12-31', '2030-01-06']] as $dates) {
            $this->proposer($this->conductrice, ['regulier' => '1', 'dates' => $dates])->assertRedirectTo('trajets/nouveau');
        }

        $this->seeNumRecords(0, 'trajet', ['id_conducteur' => $this->conductrice]);
    }

    public function testFemmesUniquementRefuseAUnConducteur(): void
    {
        $this->simulerGeocodage('Gare, 76600 Le Havre');
        $this->creerVehicule($this->passager, 4);

        $this->proposer($this->passager, ['femme_only' => '1'])->assertSessionHas(Notif::SUCCES);

        $trajet = $this->db->table('trajet')->where('id_conducteur', $this->passager)->get()->getRowArray();
        $this->seeInDatabase('preference', ['id_pref' => $trajet['id_pref'], 'femme_only' => false]);
    }

    public function testProposerRefuseLesDonneesIncoherentes(): void
    {
        $this->simulerGeocodage('Gare, 76600 Le Havre');
        $autreVehicule = $this->creerVehicule($this->passager, 4);

        foreach ([
            ['id_vehicule' => (string) $autreVehicule],
            ['places' => '5'],
            ['date' => '2029-12-31'],
            ['heure_arrivee' => '07:00'],
            ['prix' => '0'],
        ] as $donnees) {
            $this->proposer($this->conductrice, $donnees)->assertRedirectTo('trajets/nouveau');
        }

        $this->seeNumRecords(0, 'trajet', ['id_conducteur' => $this->conductrice]);
    }

    public function testAdresseInconnue(): void
    {
        $this->simulerGeocodage(null);

        $this->proposer($this->conductrice)->assertSessionHas(Notif::ERREUR);
        $this->seeNumRecords(0, 'trajet', ['id_conducteur' => $this->conductrice]);
    }

    /**
     * @param array<string, string> $parametres
     */
    private function ouvrir(int $idUser, string $chemin, array $parametres = []): TestResponse
    {
        return $this->withSession(['id_user' => $idUser])->get($chemin, $parametres);
    }

    /**
     * @param array<string, list<string>|string> $donnees remplacent les valeurs par défaut du formulaire
     */
    private function proposer(int $idUser, array $donnees = []): TestResponse
    {
        $vehicule = $this->db->table('vehicule')->select('id_vehicule')->where('id_user', $idUser)->get()->getRowArray();

        return $this->withSession(['id_user' => $idUser])->post('trajets/nouveau', $donnees + [
            'depart'        => 'Gare du Havre',
            'arrivee'       => 'IUT du Havre',
            'date'          => '2030-01-05',
            'heure_depart'  => '08:00',
            'heure_arrivee' => '08:30',
            'id_vehicule'   => (string) ($vehicule['id_vehicule'] ?? ''),
            'places'        => '3',
            'prix'          => '2',
            csrf_token()    => csrf_hash(),
        ]);
    }

    /**
     * Le service d'adresses renvoie toujours $label, ou aucun résultat si null.
     */
    private function simulerGeocodage(?string $label): void
    {
        $features = $label === null ? [] : [[
            'properties' => ['label' => $label],
            'geometry'   => ['coordinates' => [0.12, 49.49]],
        ]];

        $curl = new MockCURLRequest(config(App::class), new URI('https://data.geopf.fr/'), new Response(config(App::class)));
        $curl->setOutput((string) json_encode(['features' => $features]));
        Services::injectMock('curlrequest', $curl);
    }

    private function creerUtilisateur(string $prenom, string $sexe): int
    {
        $utilisateurs = new UtilisateurModel();

        $idUser = (int) $utilisateurs->insert([
            'nom'          => 'Test',
            'prenom'       => $prenom,
            'sexe'         => $sexe,
            'email_univ'   => strtolower($prenom) . '.trajets@etu.univ-lehavre.fr',
            'mot_de_passe' => 'inutilise',
            'id_pref'      => (int) (new PreferenceModel())->insert(['pmr' => false]),
        ]);
        $utilisateurs->builder()->where('id_user', $idUser)->update(['est_verifie' => true]);

        return $idUser;
    }

    private function creerVehicule(int $idUser, int $places): int
    {
        $this->db->table('vehicule')->insert([
            'marque'    => 'Renault',
            'modele'    => 'Clio',
            'couleur'   => 'Verte',
            'nb_places' => $places,
            'id_user'   => $idUser,
        ]);

        return (int) $this->db->insertID();
    }

    /**
     * Trajet de la conductrice le 2 janvier 2030.
     *
     * @param array<string, mixed> $donnees
     * @param array<string, bool>  $preferences
     */
    private function creerTrajet(array $donnees = [], array $preferences = []): int
    {
        $this->db->table('trajet')->insert($donnees + [
            'lieu_depart'               => 'Gare du Havre',
            'lieu_arrivee'              => 'IUT Caucriauville',
            'lat_depart'                => 49.49,
            'long_depart'               => 0.12,
            'lat_arrivee'               => 49.51,
            'long_arrivee'              => 0.16,
            'date_heure_depart_estime'  => '2030-01-02 08:00:00',
            'date_heure_arrivee_estime' => '2030-01-02 08:30:00',
            'prix_par_place'            => 2,
            'nb_places_proposees'       => 3,
            'id_conducteur'             => $this->conductrice,
            'id_vehicule'               => $this->vehicule,
            'id_pref'                   => (int) (new PreferenceModel())->insert($preferences + ['pmr' => false]),
        ]);

        return (int) $this->db->insertID();
    }

    private function reserver(int $idUser, int $idTrajet, string $statut): void
    {
        $this->db->table('reservation')->insert([
            'nb_places_reservees' => 1,
            'statut_reservation'  => $statut,
            'id_passager'         => $idUser,
            'id_trajet'           => $idTrajet,
        ]);
    }
}
