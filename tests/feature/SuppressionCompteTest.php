<?php

use App\Models\PreferenceModel;
use App\Models\UtilisateurModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use CodeIgniter\Test\TestResponse;

/**
 * @internal
 */
final class SuppressionCompteTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';

    private int $idUser;
    private int $autre;

    protected function setUp(): void
    {
        parent::setUp();

        $this->idUser = $this->creerUtilisateur('Camille');
        $this->autre  = $this->creerUtilisateur('Sacha');
    }

    public function testMauvaisMotDePasse(): void
    {
        $this->supprimer('Mauvais1')->assertRedirectTo('profil#compte');

        $this->assertSame('Camille', $this->ligne('utilisateur', ['id_user' => $this->idUser])['prenom']);
    }

    public function testDonneesPersonnellesEffacees(): void
    {
        $this->supprimer('Motdepasse1')->assertRedirectTo('connexion');
        $this->assertNull(session('id_user'));

        $utilisateur = $this->ligne('utilisateur', ['id_user' => $this->idUser]);
        $this->assertSame(['', 'Compte supprimé', 'supprime-' . $this->idUser, ''], [
            $utilisateur['nom'], $utilisateur['prenom'], $utilisateur['email_univ'], $utilisateur['mot_de_passe'],
        ]);
        $this->assertNull($utilisateur['email_facultatif']);
        $this->assertSame('Compte supprimé', UtilisateurModel::nomCourt($utilisateur));

        // Une session encore ouverte ailleurs est refusée
        $this->withSession(['id_user' => $this->idUser])->get('profil')->assertRedirectTo('connexion');

        $this->assertSame('Sacha', $this->ligne('utilisateur', ['id_user' => $this->autre])['prenom']);
    }

    public function testSeulsLesTrajetsFutursSontAnnules(): void
    {
        $passe          = $this->creerTrajet($this->idUser, '2020-01-01 08:00:00', 'termine');
        $futur          = $this->creerTrajet($this->idUser, '2090-01-01 08:00:00', 'a_venir');
        $futurAutre     = $this->creerTrajet($this->autre, '2090-01-01 08:00:00', 'a_venir');
        $surPasse       = $this->reserver($this->autre, $passe);
        $surFutur       = $this->reserver($this->autre, $futur);
        $chezAutre      = $this->reserver($this->idUser, $futurAutre);
        $vehiculeInutil = $this->creerVehicule($this->idUser);

        $this->supprimer('Motdepasse1');

        $this->assertSame('termine', $this->ligne('trajet', ['id_trajet' => $passe])['statut_trajet']);
        $this->assertSame('annule', $this->ligne('trajet', ['id_trajet' => $futur])['statut_trajet']);
        $this->assertSame('a_venir', $this->ligne('trajet', ['id_trajet' => $futurAutre])['statut_trajet']);
        $this->assertSame('acceptee', $this->ligne('reservation', ['id_reservation' => $surPasse])['statut_reservation']);
        $this->assertSame('annulee', $this->ligne('reservation', ['id_reservation' => $surFutur])['statut_reservation']);
        $this->assertSame('annulee', $this->ligne('reservation', ['id_reservation' => $chezAutre])['statut_reservation']);
        $this->dontSeeInDatabase('vehicule', ['id_vehicule' => $vehiculeInutil]);
    }

    private function supprimer(string $motDePasse): TestResponse
    {
        return $this->withSession(['id_user' => $this->idUser])
            ->post('profil/supprimer', ['mot_de_passe' => $motDePasse, csrf_token() => csrf_hash()]);
    }

    /**
     * @param array<string, int> $cle
     *
     * @return array<string, mixed>
     */
    private function ligne(string $table, array $cle): array
    {
        return (array) $this->db->table($table)->where($cle)->get()->getRowArray();
    }

    /**
     * @param array<string, mixed> $donnees
     */
    private function inserer(string $table, array $donnees): int
    {
        $this->db->table($table)->insert($donnees);

        return (int) $this->db->insertID();
    }

    private function creerUtilisateur(string $prenom): int
    {
        return $this->inserer('utilisateur', [
            'nom'              => 'Test',
            'prenom'           => $prenom,
            'sexe'             => 'F',
            'email_univ'       => strtolower($prenom) . '.suppression@etu.univ-lehavre.fr',
            'email_facultatif' => strtolower($prenom) . '@example.com',
            'mot_de_passe'     => password_hash('Motdepasse1', PASSWORD_DEFAULT),
            'est_verifie'      => true,
            'id_pref'          => $this->creerPreference(),
        ]);
    }

    private function creerPreference(): int
    {
        return (int) (new PreferenceModel())->insert(['pmr' => false]);
    }

    private function creerVehicule(int $idUser): int
    {
        return $this->inserer('vehicule', [
            'marque' => 'Renault', 'modele' => 'Clio', 'couleur' => 'Verte', 'nb_places' => 4, 'id_user' => $idUser,
        ]);
    }

    private function creerTrajet(int $conducteur, string $depart, string $statut): int
    {
        return $this->inserer('trajet', [
            'lieu_depart'               => 'Gare du Havre',
            'lieu_arrivee'              => 'IUT Caucriauville',
            'lat_depart'                => 49.49,
            'long_depart'               => 0.12,
            'lat_arrivee'               => 49.51,
            'long_arrivee'              => 0.16,
            'date_heure_depart_estime'  => $depart,
            'date_heure_arrivee_estime' => $depart,
            'prix_par_place'            => 2,
            'nb_places_proposees'       => 3,
            'statut_trajet'             => $statut,
            'id_conducteur'             => $conducteur,
            'id_vehicule'               => $this->creerVehicule($conducteur),
            'id_pref'                   => $this->creerPreference(),
        ]);
    }

    private function reserver(int $passager, int $trajet): int
    {
        return $this->inserer('reservation', [
            'nb_places_reservees' => 1, 'statut_reservation' => 'acceptee', 'id_passager' => $passager, 'id_trajet' => $trajet,
        ]);
    }
}
