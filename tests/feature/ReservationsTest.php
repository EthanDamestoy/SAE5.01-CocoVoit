<?php

use App\Models\PreferenceModel;
use App\Models\UtilisateurModel;
use CodeIgniter\I18n\Time;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use CodeIgniter\Test\TestResponse;
use Config\Services;
use Tests\Support\FauxPaiementService;

/**
 * Réservation d'un trajet payée avec Stripe (simulé) et annulation remboursée.
 *
 * @internal
 */
final class ReservationsTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';

    private int $conductrice;
    private int $passager;
    private int $vehicule;

    private FauxPaiementService $stripe;

    protected function setUp(): void
    {
        parent::setUp();

        Time::setTestNow('2030-01-01 12:00:00');

        $this->conductrice = $this->creerUtilisateur('Camille', 'F');
        $this->passager    = $this->creerUtilisateur('Paul', 'M');
        $this->vehicule    = $this->creerVehicule($this->conductrice);

        $this->stripe = new FauxPaiementService();
        Services::injectMock('paiementService', $this->stripe);
    }

    protected function tearDown(): void
    {
        Time::setTestNow();
        Services::reset();

        parent::tearDown();
    }

    public function testReserverMeneAuPaiementSansCreerDeReservation(): void
    {
        $trajet = $this->creerTrajet();

        $this->reserver($this->passager, $trajet, 2)->assertRedirectTo(FauxPaiementService::URL_PAIEMENT);

        $this->assertSame([['id_trajet' => $trajet, 'places' => 2]], $this->stripe->sessions);
        $this->dontSeeInDatabase('reservation', ['id_trajet' => $trajet]);
    }

    public function testReserverRefuseLesDemandesImpossibles(): void
    {
        $trajet      = $this->creerTrajet();
        $femmes      = $this->creerTrajet([], ['femme_only' => true]);
        $dejaReserve = $this->creerTrajet();
        $this->ajouterReservation($this->passager, $dejaReserve);
        $passe = $this->creerTrajet(['date_heure_depart_estime' => '2029-12-01 08:00:00']);

        $this->reserver($this->conductrice, $trajet, 1)->assertSessionHas('error', lang('Reservations.propreTrajet'));
        $this->reserver($this->passager, $femmes, 1)->assertSessionHas('error', lang('Reservations.femmesUniquement'));
        $this->reserver($this->passager, $dejaReserve, 1)->assertSessionHas('error', lang('Reservations.dejaReserve'));
        $this->reserver($this->passager, $trajet, 4)->assertSessionHas('error', lang('Reservations.placesInsuffisantes', ['places' => 3]));
        $this->reserver($this->passager, $passe, 1)->assertSessionHas('error', lang('Reservations.trajetIndisponible'));
        $this->reserver($this->passager, 999999, 1)->assertSessionHas('error', lang('Reservations.trajetIndisponible'));

        $this->assertSame([], $this->stripe->sessions);
    }

    public function testReserverAvecLaCarteEnregistree(): void
    {
        $trajet = $this->creerTrajet();
        $this->enregistrerCarte($this->passager);

        $this->reserver($this->passager, $trajet, 2)->assertSessionHas('success', lang('Reservations.reserveeAvecCarte'));

        $this->assertSame([['client' => 'cus_test_1', 'carte' => 'pm_test_1', 'montant' => 4.0]], $this->stripe->debits);
        $this->assertSame([], $this->stripe->sessions);
        $this->seeInDatabase('reservation', [
            'id_trajet'             => $trajet,
            'id_passager'           => $this->passager,
            'nb_places_reservees'   => 2,
            'statut_reservation'    => 'en_attente',
            'montant_paye'          => 4,
            'stripe_session_id'     => null,
            'stripe_payment_intent' => 'pi_carte_1',
        ]);
    }

    public function testCarteRefuseeMeneALaPageDePaiement(): void
    {
        $trajet = $this->creerTrajet();
        $this->enregistrerCarte($this->passager);
        $this->stripe->carteRefusee = true;

        $this->reserver($this->passager, $trajet, 1)->assertRedirectTo(FauxPaiementService::URL_PAIEMENT);

        $this->dontSeeInDatabase('reservation', ['id_trajet' => $trajet]);
    }

    public function testPaiementReussiCreeLaReservationUneSeuleFois(): void
    {
        $trajet = $this->creerTrajet();
        $this->stripe->paiement = $this->paiement($trajet, $this->passager);

        $this->retourPaiement($this->passager)->assertSessionHas('success', lang('Reservations.reservee'));
        $this->retourPaiement($this->passager)->assertRedirectTo('trajets');

        $this->seeNumRecords(1, 'reservation', ['id_trajet' => $trajet]);
        $this->seeInDatabase('reservation', [
            'id_trajet'             => $trajet,
            'id_passager'           => $this->passager,
            'nb_places_reservees'   => 2,
            'statut_reservation'    => 'en_attente',
            'montant_paye'          => 4,
            'stripe_session_id'     => 'cs_test_1',
            'stripe_payment_intent' => 'pi_test_1',
        ]);
    }

    public function testPaiementNonPayeOuDUnAutreUtilisateur(): void
    {
        $trajet = $this->creerTrajet();

        $this->retourPaiement($this->passager)->assertSessionHas('error', lang('Reservations.paiementNonValide'));

        $this->stripe->paiement = $this->paiement($trajet, $this->passager);
        $autre = $this->creerUtilisateur('Lea', 'F');
        $this->retourPaiement($autre)->assertSessionHas('error', lang('Reservations.paiementNonValide'));

        $this->dontSeeInDatabase('reservation', ['id_trajet' => $trajet]);
    }

    public function testTrajetCompletPendantLePaiementRembourse(): void
    {
        $trajet = $this->creerTrajet(['nb_places_proposees' => 2]);
        $autre  = $this->creerUtilisateur('Lea', 'F');
        $this->ajouterReservation($autre, $trajet, 1);
        $this->stripe->paiement = $this->paiement($trajet, $this->passager);

        $this->retourPaiement($this->passager)->assertSessionHas('error', lang('Reservations.devenuIndisponible'));

        $this->assertSame(['pi_test_1'], $this->stripe->rembourses);
        $this->dontSeeInDatabase('reservation', ['id_passager' => $this->passager]);
    }

    public function testAnnulerRembourseLeTrajetPaye(): void
    {
        $trajet      = $this->creerTrajet();
        $reservation = $this->ajouterReservation($this->passager, $trajet, 1, 'pi_test_1');

        $this->ouvrir($this->passager, 'trajets')->assertSee('reservations/' . $reservation . '/annuler');

        $this->annuler($this->passager, $reservation)->assertSessionHas('success', lang('Reservations.annuleeRemboursee'));

        $this->assertSame(['pi_test_1'], $this->stripe->rembourses);
        $this->seeInDatabase('reservation', ['id_reservation' => $reservation, 'statut_reservation' => 'annulee']);
        $this->dontSeeInDatabase('reservation', ['id_reservation' => $reservation, 'date_remboursement' => null]);
    }

    public function testAnnulerUneReservationSansPaiementOuInterdite(): void
    {
        $trajet      = $this->creerTrajet();
        $reservation = $this->ajouterReservation($this->passager, $trajet);

        $this->annuler($this->conductrice, $reservation)->assertSessionHas('error', lang('Reservations.annulationImpossible'));
        $this->annuler($this->passager, $reservation)->assertSessionHas('success', lang('Reservations.annulee'));
        $this->annuler($this->passager, $reservation)->assertSessionHas('error', lang('Reservations.annulationImpossible'));

        $this->assertSame([], $this->stripe->rembourses);
    }

    private function enregistrerCarte(int $idUser): void
    {
        $this->db->table('utilisateur')->where('id_user', $idUser)->update([
            'stripe_client_id' => 'cus_test_1',
            'stripe_carte_id'  => 'pm_test_1',
            'carte_marque'     => 'visa',
            'carte_fin'        => '4242',
            'carte_expiration' => '12/2034',
        ]);
    }

    private function reserver(int $idUser, int $idTrajet, int $places): TestResponse
    {
        return $this->withSession(['id_user' => $idUser])
            ->post('trajets/' . $idTrajet . '/reserver', ['places' => (string) $places, csrf_token() => csrf_hash()]);
    }

    private function retourPaiement(int $idUser): TestResponse
    {
        return $this->ouvrir($idUser, 'paiement/succes', ['session_id' => 'cs_test_1']);
    }

    private function annuler(int $idUser, int $idReservation): TestResponse
    {
        return $this->withSession(['id_user' => $idUser])
            ->post('reservations/' . $idReservation . '/annuler', [csrf_token() => csrf_hash()]);
    }

    /**
     * @param array<string, string> $parametres
     */
    private function ouvrir(int $idUser, string $chemin, array $parametres = []): TestResponse
    {
        return $this->withSession(['id_user' => $idUser])->get($chemin, $parametres);
    }

    /**
     * Session Stripe payée : 2 places à 2 €.
     *
     * @return array{id_trajet: int, id_passager: int, places: int, montant: float, payment_intent: string}
     */
    private function paiement(int $idTrajet, int $idPassager): array
    {
        return ['id_trajet' => $idTrajet, 'id_passager' => $idPassager, 'places' => 2, 'montant' => 4.0, 'payment_intent' => 'pi_test_1'];
    }

    private function creerUtilisateur(string $prenom, string $sexe): int
    {
        $utilisateurs = new UtilisateurModel();

        $idUser = (int) $utilisateurs->insert([
            'nom'          => 'Test',
            'prenom'       => $prenom,
            'sexe'         => $sexe,
            'email_univ'   => strtolower($prenom) . '.reservations@etu.univ-lehavre.fr',
            'mot_de_passe' => 'inutilise',
            'id_pref'      => (int) (new PreferenceModel())->insert(['pmr' => false]),
        ]);
        $utilisateurs->builder()->where('id_user', $idUser)->update(['est_verifie' => true]);

        return $idUser;
    }

    private function creerVehicule(int $idUser): int
    {
        $this->db->table('vehicule')->insert([
            'marque' => 'Renault', 'modele' => 'Clio', 'couleur' => 'Vert', 'nb_places' => 4, 'id_user' => $idUser,
        ]);

        return (int) $this->db->insertID();
    }

    /**
     * Trajet de la conductrice le 2 janvier 2030 : 3 places à 2 €.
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

    private function ajouterReservation(int $idUser, int $idTrajet, int $places = 1, ?string $paymentIntent = null): int
    {
        $this->db->table('reservation')->insert([
            'nb_places_reservees'   => $places,
            'statut_reservation'    => 'en_attente',
            'stripe_payment_intent' => $paymentIntent,
            'id_passager'           => $idUser,
            'id_trajet'             => $idTrajet,
        ]);

        return (int) $this->db->insertID();
    }
}
