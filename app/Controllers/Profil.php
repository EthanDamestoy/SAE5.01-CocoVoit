<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Constantes\CleSession;
use App\Constantes\Compte;
use App\Constantes\Notif;
use App\Constantes\Page;
use App\Models\VehiculeModel;
use App\Services\ProfilService;
use App\Validation\CatalogueVehicule;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\HTTP\RedirectResponse;
use Config\Services;

final class Profil extends BaseController
{
    protected $helpers = ['form', 'html'];

    private const REGLES_VEHICULE = [
        'marque'    => ['label' => 'Profil.champMarque', 'rules' => 'required|marque_connue'],
        'modele'    => ['label' => 'Profil.champModele', 'rules' => 'required|modele_connu[marque]'],
        'couleur'   => ['label' => 'Profil.champCouleur', 'rules' => 'required|in_list[Blanche,Noire,Grise,Argent,Bleue,Rouge,Verte,Jaune,Orange,Marron,Beige,Violette]'],
        'nb_places' => ['label' => 'Profil.champPlaces', 'rules' => 'required|is_natural_no_zero|less_than_equal_to[' . VehiculeModel::PLACES_MAX . ']'],
        'moteur'    => ['label' => 'Profil.champMoteur', 'rules' => 'required|in_list[electrique,thermique,hybride]'],
    ];

    private readonly ProfilService $profilService;

    public function __construct()
    {
        $this->profilService = Services::profilService();
    }

    public function index(): ResponseInterface|string
    {
        $idUser = $this->getUserId();

        if ($idUser === null) {
            return redirect()->to(Page::CONNEXION)->with(Notif::INFO, lang('Connexion.requise'));
        }

        $profil = $this->profilService->findById($idUser);

        if ($profil === null) {
            return $this->errorResponse(lang('Profil.introuvable'), 404);
        }

        return view('profil/profil', [
            'utilisateur' => $profil['utilisateur'],
            'vehicules'   => $profil['vehicules'],
            'preferences' => $profil['preferences'],
            'avisRecus'   => $this->profilService->findAvisRecus($idUser),
            'stats'       => $this->profilService->statistiques($idUser),
            'carte'       => Services::carteService()->carte($idUser),
        ]);
    }

    public function modifierPhoto(): RedirectResponse
    {
        $idUser = $this->getUserId();

        if ($idUser === null) {
            return redirect()->to(Page::CONNEXION)->with(Notif::INFO, lang('Connexion.requise'));
        }

        if (! $this->validate(['photo' => 'is_image[photo]|mime_in[photo,image/jpeg,image/png,image/webp]|max_size[photo,2048]'])) {
            return redirect()->to(Page::PROFIL)->with(Notif::ERREURS, $this->validator->getErrors())->with(Notif::MODAL, 'photo-modifier');
        }

        $fichier = $this->request->getFile('photo');

        if ($fichier !== null && $fichier->isValid()) {
            $photo = 'data:' . $fichier->getMimeType() . ';base64,' . base64_encode((string) file_get_contents($fichier->getTempName()));
        } elseif ($this->request->getPost('retirer_photo')) {
            $photo = null;
        } else {
            return redirect()->to(Page::PROFIL);
        }

        if (! $this->profilService->setPhoto($idUser, $photo)) {
            return redirect()->to(Page::PROFIL)->with(Notif::ERREUR, lang('Profil.photoErreur'));
        }

        return redirect()->to(Page::PROFIL)->with(Notif::SUCCES, lang($photo === null ? 'Profil.photoRetiree' : 'Profil.photoModifiee'));
    }

    public function preferences(): RedirectResponse
    {
        $idUser = $this->getUserId();

        if ($idUser === null) {
            return redirect()->to(Page::CONNEXION)->with(Notif::INFO, lang('Connexion.requise'));
        }

        if (! $this->profilService->updatePreferences($idUser, (array) $this->request->getPost())) {
            return redirect()->to(Page::PROFIL)->with(Notif::ERREUR, lang('Profil.preferencesErreur'));
        }

        return redirect()->to(Page::PROFIL)->with(Notif::SUCCES, lang('Profil.preferencesModifiees'));
    }

    public function modifierEmail(): RedirectResponse
    {
        $idUser = $this->getUserId();

        if ($idUser === null) {
            return redirect()->to(Page::CONNEXION)->with(Notif::INFO, lang('Connexion.requise'));
        }

        if (! $this->validate(['email_facultatif' => ['label' => 'Profil.champEmail', 'rules' => 'permit_empty|max_length[' . Compte::EMAIL_MAX . ']|valid_email']])) {
            return redirect()->to(Page::COMPTE)->withInput()->with(Notif::ERREURS, $this->validator->getErrors())->with(Notif::MODAL, 'email-modifier');
        }

        if (! $this->profilService->setEmailFacultatif($idUser, (string) $this->request->getPost('email_facultatif'))) {
            return redirect()->to(Page::COMPTE)->with(Notif::ERREUR, lang('Profil.emailErreur'));
        }

        return redirect()->to(Page::COMPTE)->with(Notif::SUCCES, lang('Profil.emailModifie'));
    }

    public function changerMotDePasse(): RedirectResponse
    {
        $idUser = $this->getUserId();

        if ($idUser === null) {
            return redirect()->to(Page::CONNEXION)->with(Notif::INFO, lang('Connexion.requise'));
        }

        // Mêmes exigences qu'à l'inscription
        $rules = [
            'mot_de_passe_actuel'  => ['label' => 'Profil.champMotDePasseActuel', 'rules' => 'required'],
            'nouveau_mot_de_passe' => [
                'label'  => 'Profil.champNouveauMotDePasse',
                'rules'  => Compte::REGLES_MOT_DE_PASSE,
                'errors' => [
                    'min_length'  => 'Compte.motDePasseTropCourt',
                    'max_length'  => 'Compte.motDePasseTropLong',
                    'regex_match' => 'Compte.motDePasseFormat',
                ],
            ],
            'confirmation' => [
                'rules'  => 'required|matches[nouveau_mot_de_passe]',
                'errors' => [
                    'required' => 'Compte.confirmationRequise',
                    'matches'  => 'Compte.confirmationDifferente',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(Page::COMPTE)->with(Notif::ERREURS, $this->validator->getErrors())->with(Notif::MODAL, 'mot-de-passe');
        }

        $change = $this->profilService->changerMotDePasse(
            $idUser,
            (string) $this->request->getPost('mot_de_passe_actuel'),
            (string) $this->request->getPost('nouveau_mot_de_passe'),
        );

        if (! $change) {
            return redirect()->to(Page::COMPTE)->with(Notif::ERREUR, lang('Profil.motDePasseIncorrect'))->with(Notif::MODAL, 'mot-de-passe');
        }

        return redirect()->to(Page::COMPTE)->with(Notif::SUCCES, lang('Profil.motDePasseModifie'));
    }

    /**
     * Le mot de passe est redemandé : la suppression est définitive.
     */
    public function supprimerCompte(): RedirectResponse
    {
        $idUser = $this->getUserId();

        if ($idUser === null) {
            return redirect()->to(Page::CONNEXION)->with(Notif::INFO, lang('Connexion.requise'));
        }

        $carte = Services::carteService()->carte($idUser);

        if (! $this->profilService->supprimerCompte($idUser, (string) $this->request->getPost('mot_de_passe'))) {
            return redirect()->to(Page::COMPTE)->with(Notif::ERREUR, lang('Profil.compteSupprErreur'))->with(Notif::MODAL, 'compte-supprimer');
        }

        if ($carte !== null) {
            try {
                Services::paiementService()->supprimerCarte($carte['id']);
            } catch (\RuntimeException $e) {
                log_message('error', 'Carte ' . $carte['id'] . ' non retirée chez Stripe : ' . $e->getMessage());
            }
        }

        session()->remove([CleSession::ID_USER, CleSession::UTILISATEUR]);
        session()->regenerate(true);

        return redirect()->to(Page::CONNEXION)->with(Notif::SUCCES, lang('Profil.compteSupprime'));
    }

    public function ajouterVehicule(): RedirectResponse
    {
        $idUser = $this->getUserId();

        if ($idUser === null) {
            return redirect()->to(Page::CONNEXION)->with(Notif::INFO, lang('Connexion.requise'));
        }

        $vehicule = $this->vehiculeDuFormulaire();

        if (! $this->validateData($vehicule, self::REGLES_VEHICULE)) {
            return redirect()->back()->withInput()->with(Notif::ERREURS, $this->validator->getErrors())->with(Notif::MODAL, 'vehicule-ajouter');
        }

        if (! $this->profilService->ajouterVehicule($idUser, $vehicule)) {
            return redirect()->back()->withInput()->with(Notif::ERREUR, lang('Profil.vehiculeAjoutErreur'));
        }

        return redirect()->back()->with(Notif::SUCCES, lang('Profil.vehiculeAjoute'));
    }

    public function mettreAJourVehicule(string $id): RedirectResponse
    {
        $idUser = $this->getUserId();

        if ($idUser === null) {
            return redirect()->to(Page::CONNEXION)->with(Notif::INFO, lang('Connexion.requise'));
        }

        $idVehicule = (int) $id;

        if (! $this->profilService->vehiculeAppartientA($idVehicule, $idUser)) {
            return redirect()->back()->with(Notif::ERREUR, lang('Profil.vehiculeIntrouvable'));
        }

        $vehicule = $this->vehiculeDuFormulaire();

        if (! $this->validateData($vehicule, self::REGLES_VEHICULE)) {
            return redirect()->back()->with(Notif::ERREURS, $this->validator->getErrors())->with(Notif::MODAL, 'vehicule-modifier-' . $idVehicule);
        }

        if (! $this->profilService->modifierVehicule($idVehicule, $idUser, $vehicule)) {
            return redirect()->back()->with(Notif::ERREUR, lang('Profil.vehiculeModifErreur'));
        }

        return redirect()->back()->with(Notif::SUCCES, lang('Profil.vehiculeModifie'));
    }

    public function supprimerVehicule(string $id): RedirectResponse
    {
        $idUser = $this->getUserId();

        if ($idUser === null) {
            return redirect()->to(Page::CONNEXION)->with(Notif::INFO, lang('Connexion.requise'));
        }

        $idVehicule = (int) $id;

        if (! $this->profilService->vehiculeAppartientA($idVehicule, $idUser)) {
            return redirect()->back()->with(Notif::ERREUR, lang('Profil.vehiculeIntrouvable'));
        }

        if ($this->profilService->vehiculeUtiliseDansTrajet($idVehicule)) {
            return redirect()->back()->with(Notif::ERREUR, lang('Profil.vehiculeUtilise'));
        }

        if (! $this->profilService->supprimerVehicule($idVehicule, $idUser)) {
            return redirect()->back()->with(Notif::ERREUR, lang('Profil.vehiculeSupprErreur'));
        }

        return redirect()->back()->with(Notif::SUCCES, lang('Profil.vehiculeSupprime'));
    }

    public function profilPublic(string $id): string
    {
        return view('profil/public', ['utilisateur' => ['id_user' => $id]]);
    }

    /**
     * Données du formulaire véhicule. Marque et modèle prennent leur nom officiel s'ils sont dans le catalogue.
     *
     * @return array<string, mixed>
     */
    private function vehiculeDuFormulaire(): array
    {
        $vehicule = (array) $this->request->getPost(['marque', 'modele', 'couleur', 'nb_places', 'moteur']);

        $marque = $vehicule['marque'] ?? null;
        $modele = $vehicule['modele'] ?? null;

        $vehicule['marque'] = CatalogueVehicule::marque($marque) ?? $marque;
        $vehicule['modele'] = CatalogueVehicule::modele($marque, $modele) ?? $modele;

        return $vehicule;
    }

    private function getUserId(): ?int
    {
        $session = session();
        $idUser = $session->get(CleSession::ID_USER) ?? $session->get('user_id') ?? $session->get('id');

        return is_numeric($idUser) ? (int) $idUser : null;
    }

    private function errorResponse(string $message, int $status): ResponseInterface
    {
        return $this->response
            ->setStatusCode($status)
            ->setBody(esc($message));
    }
}
