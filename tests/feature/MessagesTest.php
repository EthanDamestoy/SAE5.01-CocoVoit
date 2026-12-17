<?php

use App\Constantes\Notif;
use App\Models\MessageModel;
use App\Models\PreferenceModel;
use App\Models\UtilisateurModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use CodeIgniter\Test\TestResponse;

/**
 * @internal
 */
final class MessagesTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';

    private int $conducteur;
    private int $passager;
    private int $trajet;

    protected function setUp(): void
    {
        parent::setUp();

        $this->conducteur = $this->creerUtilisateur('Camille');
        $this->passager   = $this->creerUtilisateur('Pascale');
        $this->trajet     = $this->creerTrajet();
        $this->reserver($this->passager, 'acceptee');
    }

    public function testInaccessibleSansConnexion(): void
    {
        foreach (['messages', $this->chemin(), $this->chemin() . '/nouveaux'] as $chemin) {
            $this->withSession([])->get($chemin)->assertRedirectTo('connexion');
        }
    }

    public function testConducteurEtPassagerDiscutent(): void
    {
        $this->envoyer($this->passager, 'On part où ?')->assertRedirectTo($this->chemin());
        $this->envoyer($this->conducteur, 'Devant la gare')->assertRedirectTo($this->chemin());

        foreach ([$this->conducteur, $this->passager] as $idUser) {
            $page = $this->ouvrir($idUser, $this->chemin());
            $page->assertSee('On part où ?');
            $page->assertSee('Devant la gare');

            $liste = $this->ouvrir($idUser, 'messages');
            $liste->assertSee('Gare du Havre');
            $liste->assertSee('Devant la gare');
        }
    }

    public function testAccesSelonLeStatutDeLaReservation(): void
    {
        $enAttente = $this->creerUtilisateur('Attente');
        $this->reserver($enAttente, 'en_attente');
        $this->ouvrir($enAttente, $this->chemin())->assertStatus(200);

        $refuse = $this->creerUtilisateur('Refus');
        $this->reserver($refuse, 'refusee');
        $annule = $this->creerUtilisateur('Annulation');
        $this->reserver($annule, 'annulee');

        foreach ([$refuse, $annule, $this->creerUtilisateur('Autre')] as $idUser) {
            $this->ouvrir($idUser, 'messages')->assertDontSee('Gare du Havre');
            $this->assertIntrouvable(fn() => $this->ouvrir($idUser, $this->chemin()));
            $this->assertIntrouvable(fn() => $this->ouvrir($idUser, $this->chemin() . '/nouveaux'));
            $this->assertIntrouvable(fn() => $this->envoyer($idUser, 'Intrusion'));
        }

        $this->dontSeeInDatabase('message', ['contenu' => 'Intrusion']);
    }

    public function testTrajetInexistant(): void
    {
        foreach (['999999', '99999999999999999999'] as $id) {
            $this->assertIntrouvable(fn() => $this->ouvrir($this->passager, 'messages/trajet/' . $id));
        }
    }

    public function testMessageVideOuTropLongRefuse(): void
    {
        $this->envoyer($this->passager, "  \r\n ")->assertSessionHas(Notif::ERREUR);
        $this->envoyer($this->passager, str_repeat('é', MessageModel::LONGUEUR_MAX + 1))->assertSessionHas(Notif::ERREUR);
        $this->seeNumRecords(0, 'message', ['id_trajet' => $this->trajet]);

        $this->envoyer($this->passager, str_repeat('é', MessageModel::LONGUEUR_MAX - 2) . "\r\né");
        $this->seeNumRecords(1, 'message', ['id_trajet' => $this->trajet]);
    }

    public function testContenuEchappe(): void
    {
        $this->envoyer($this->passager, '<script>alert(1)</script>');

        foreach (['messages', $this->chemin(), $this->chemin() . '/nouveaux'] as $chemin) {
            $html = (string) $this->ouvrir($this->conducteur, $chemin)->response()->getBody();
            $this->assertStringContainsString('&lt;script&gt;alert(1)', $html);
            $this->assertStringNotContainsString('<script>alert(1)', $html);
        }
    }

    public function testNouveauxMessagesSeulement(): void
    {
        $this->envoyer($this->passager, 'Premier');
        $dernier = (int) model(MessageModel::class)->duTrajet($this->trajet)[0]['id_message'];
        $this->envoyer($this->conducteur, 'Second');

        $html = (string) $this->ouvrir($this->passager, $this->chemin() . '/nouveaux', ['apres' => (string) $dernier])
            ->response()->getBody();

        $this->assertStringContainsString('Second', $html);
        $this->assertStringNotContainsString('Premier', $html);
        $this->assertStringNotContainsString('<html', $html);
    }

    public function testMessageCensureEtExpediteurAnonymeMasques(): void
    {
        $this->envoyer($this->passager, 'Contenu interdit');
        model(MessageModel::class)->builder()->where('id_trajet', $this->trajet)->update(['est_censure' => true]);
        model(UtilisateurModel::class)->builder()->where('id_user', $this->passager)->update(['est_anonyme' => true]);

        foreach (['messages', $this->chemin()] as $chemin) {
            $page = $this->ouvrir($this->conducteur, $chemin);
            $page->assertDontSee('Contenu interdit');
            $page->assertSee('Message supprimé par la modération');
            $page->assertDontSee('Pascale');
        }
    }

    private function chemin(): string
    {
        return 'messages/trajet/' . $this->trajet;
    }

    /**
     * @param array<string, string> $parametres
     */
    private function ouvrir(int $idUser, string $chemin, array $parametres = []): TestResponse
    {
        return $this->withSession(['id_user' => $idUser])->get($chemin, $parametres);
    }

    private function envoyer(int $idUser, string $contenu): TestResponse
    {
        return $this->withSession(['id_user' => $idUser])
            ->post($this->chemin(), ['contenu' => $contenu, csrf_token() => csrf_hash()]);
    }

    private function assertIntrouvable(callable $requete): void
    {
        try {
            $requete();
        } catch (PageNotFoundException $e) {
            $this->assertSame('Discussion introuvable.', $e->getMessage());

            return;
        }

        $this->fail('La discussion aurait dû être introuvable.');
    }

    private function creerUtilisateur(string $prenom): int
    {
        $utilisateurs = new UtilisateurModel();

        $idUser = (int) $utilisateurs->insert([
            'nom'          => 'Test',
            'prenom'       => $prenom,
            'sexe'         => 'N',
            'email_univ'   => strtolower($prenom) . '.messages@etu.univ-lehavre.fr',
            'mot_de_passe' => 'inutilise',
            'id_pref'      => $this->creerPreference(),
        ]);
        $utilisateurs->builder()->where('id_user', $idUser)->update(['est_verifie' => true]);

        return $idUser;
    }

    private function creerPreference(): int
    {
        return (int) (new PreferenceModel())->insert(['pmr' => false]);
    }

    private function creerTrajet(): int
    {
        $this->db->table('vehicule')->insert([
            'marque'          => 'Renault',
            'modele'          => 'Clio',
            'couleur'         => 'Verte',
            'nb_places'       => 5,
            'id_user'         => $this->conducteur,
        ]);
        $idVehicule = (int) $this->db->insertID();

        $this->db->table('trajet')->insert([
            'lieu_depart'               => 'Gare du Havre',
            'lieu_arrivee'              => 'IUT Caucriauville',
            'lat_depart'                => 49.49,
            'long_depart'               => 0.12,
            'lat_arrivee'               => 49.51,
            'long_arrivee'              => 0.16,
            'date_heure_depart_estime'  => '2030-01-01 08:00:00',
            'date_heure_arrivee_estime' => '2030-01-01 08:30:00',
            'prix_par_place'            => 2,
            'nb_places_proposees'       => 4,
            'id_conducteur'             => $this->conducteur,
            'id_vehicule'               => $idVehicule,
            'id_pref'                   => $this->creerPreference(),
        ]);

        return (int) $this->db->insertID();
    }

    private function reserver(int $idUser, string $statut): void
    {
        $this->db->table('reservation')->insert([
            'nb_places_reservees' => 1,
            'statut_reservation'  => $statut,
            'id_passager'         => $idUser,
            'id_trajet'           => $this->trajet,
        ]);
    }
}
