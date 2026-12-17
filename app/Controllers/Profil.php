<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\ProfilService;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\HTTP\RedirectResponse;
use Config\Services;

final class Profil extends BaseController
{
    protected $helpers = ['form', 'html'];

    private const PAGE_CONNEXION = '/connexion';
    private const PAGE_PROFIL    = '/profil';
    private const PAGE_COMPTE    = '/profil#compte';

    private const REGLES_VEHICULE = [
        'marque'    => 'required|max_length[50]',
        'modele'    => 'required|max_length[50]',
        'couleur'   => 'required|max_length[30]',
        'nb_places' => 'required|is_natural_no_zero|less_than_equal_to[8]',
        'moteur'    => 'required|in_list[electrique,thermique,hybride]', // clés de VehiculeModel::MOTEURS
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
            return redirect()->to(self::PAGE_CONNEXION)->with('error', lang('Profil.connexionRequise'));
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
        ]);
    }

    public function modifierPhoto(): RedirectResponse
    {
        $idUser = $this->getUserId();

        if ($idUser === null) {
            return redirect()->to(self::PAGE_CONNEXION)->with('error', lang('Profil.connexionRequise'));
        }

        if (! $this->validate(['photo' => 'is_image[photo]|mime_in[photo,image/jpeg,image/png,image/webp]|max_size[photo,2048]'])) {
            return redirect()->to(self::PAGE_PROFIL)->with('errors', $this->validator->getErrors())->with('modal', 'photo-modifier');
        }

        $fichier = $this->request->getFile('photo');

        if ($fichier !== null && $fichier->isValid()) {
            $photo = 'data:' . $fichier->getMimeType() . ';base64,' . base64_encode((string) file_get_contents($fichier->getTempName()));
        } elseif ($this->request->getPost('retirer_photo')) {
            $photo = null;
        } else {
            return redirect()->to(self::PAGE_PROFIL);
        }

        if (! $this->profilService->setPhoto($idUser, $photo)) {
            return redirect()->to(self::PAGE_PROFIL)->with('error', lang('Profil.photoErreur'));
        }

        return redirect()->to(self::PAGE_PROFIL)->with('success', lang($photo === null ? 'Profil.photoRetiree' : 'Profil.photoModifiee'));
    }

    public function preferences(): RedirectResponse
    {
        $idUser = $this->getUserId();

        if ($idUser === null) {
            return redirect()->to(self::PAGE_CONNEXION)->with('error', lang('Profil.connexionRequise'));
        }

        if (! $this->profilService->updatePreferences($idUser, (array) $this->request->getPost())) {
            return redirect()->to(self::PAGE_PROFIL)->with('error', lang('Profil.preferencesErreur'));
        }

        return redirect()->to(self::PAGE_PROFIL)->with('success', lang('Profil.preferencesModifiees'));
    }

    public function basculerAnonyme(): RedirectResponse
    {
        $idUser = $this->getUserId();

        if ($idUser === null) {
            return redirect()->to(self::PAGE_CONNEXION)->with('error', lang('Profil.connexionRequise'));
        }

        $anonyme = (bool) $this->request->getPost('est_anonyme');

        if (! $this->profilService->setAnonyme($idUser, $anonyme)) {
            return redirect()->to(self::PAGE_PROFIL)->with('error', lang('Profil.anonymeErreur'));
        }

        return redirect()->to(self::PAGE_PROFIL)->with('success', lang($anonyme ? 'Profil.anonymeActive' : 'Profil.anonymeDesactive'));
    }

    public function modifierEmail(): RedirectResponse
    {
        $idUser = $this->getUserId();

        if ($idUser === null) {
            return redirect()->to(self::PAGE_CONNEXION)->with('error', lang('Profil.connexionRequise'));
        }

        if (! $this->validate(['email_facultatif' => 'permit_empty|max_length[100]|valid_email'])) {
            return redirect()->to(self::PAGE_COMPTE)->withInput()->with('errors', $this->validator->getErrors())->with('modal', 'email-modifier');
        }

        if (! $this->profilService->setEmailFacultatif($idUser, (string) $this->request->getPost('email_facultatif'))) {
            return redirect()->to(self::PAGE_COMPTE)->with('error', lang('Profil.emailErreur'));
        }

        return redirect()->to(self::PAGE_COMPTE)->with('success', lang('Profil.emailModifie'));
    }

    public function changerMotDePasse(): RedirectResponse
    {
        $idUser = $this->getUserId();

        if ($idUser === null) {
            return redirect()->to(self::PAGE_CONNEXION)->with('error', lang('Profil.connexionRequise'));
        }

        // Mêmes exigences qu'à l'inscription
        $rules = [
            'mot_de_passe_actuel'  => 'required',
            'nouveau_mot_de_passe' => [
                'rules'  => 'required|min_length[8]|max_length[72]|regex_match[/\A(?=.*\p{Ll})(?=.*\p{Lu})(?=.*\d)/su]',
                'errors' => [
                    'min_length'  => lang('Profil.motDePasseTropCourt'),
                    'regex_match' => lang('Profil.motDePasseFormat'),
                ],
            ],
            'confirmation' => [
                'rules'  => 'required|matches[nouveau_mot_de_passe]',
                'errors' => ['matches' => lang('Profil.confirmationDifferente')],
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(self::PAGE_COMPTE)->with('errors', $this->validator->getErrors())->with('modal', 'mot-de-passe');
        }

        $change = $this->profilService->changerMotDePasse(
            $idUser,
            (string) $this->request->getPost('mot_de_passe_actuel'),
            (string) $this->request->getPost('nouveau_mot_de_passe'),
        );

        if (! $change) {
            return redirect()->to(self::PAGE_COMPTE)->with('error', lang('Profil.motDePasseIncorrect'))->with('modal', 'mot-de-passe');
        }

        return redirect()->to(self::PAGE_COMPTE)->with('success', lang('Profil.motDePasseModifie'));
    }

    public function vehicules(): ResponseInterface|string
    {
        $idUser = $this->getUserId();

        if ($idUser === null) {
            return redirect()->to(self::PAGE_CONNEXION)->with('error', lang('Profil.connexionRequise'));
        }

        return view('profil/vehicules', ['vehicules' => $this->profilService->findVehicules($idUser)]);
    }

    public function ajouterVehicule(): RedirectResponse
    {
        $idUser = $this->getUserId();

        if ($idUser === null) {
            return redirect()->to(self::PAGE_CONNEXION)->with('error', lang('Profil.connexionRequise'));
        }

        $vehicule = $this->vehiculeDuFormulaire();

        if (! $this->validateData($vehicule, self::REGLES_VEHICULE)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors())->with('modal', 'vehicule-ajouter');
        }

        if (! $this->profilService->ajouterVehicule($idUser, $vehicule)) {
            return redirect()->back()->withInput()->with('error', lang('Profil.vehiculeAjoutErreur'));
        }

        return redirect()->back()->with('success', lang('Profil.vehiculeAjoute'));
    }

    public function mettreAJourVehicule(string $id): RedirectResponse
    {
        $idUser = $this->getUserId();

        if ($idUser === null) {
            return redirect()->to(self::PAGE_CONNEXION)->with('error', lang('Profil.connexionRequise'));
        }

        $idVehicule = (int) $id;

        if (! $this->profilService->vehiculeAppartientA($idVehicule, $idUser)) {
            return redirect()->back()->with('error', lang('Profil.vehiculeIntrouvable'));
        }

        $vehicule = $this->vehiculeDuFormulaire();

        if (! $this->validateData($vehicule, self::REGLES_VEHICULE)) {
            return redirect()->back()->with('errors', $this->validator->getErrors())->with('modal', 'vehicule-modifier-' . $idVehicule);
        }

        if (! $this->profilService->modifierVehicule($idVehicule, $idUser, $vehicule)) {
            return redirect()->back()->with('error', lang('Profil.vehiculeModifErreur'));
        }

        return redirect()->back()->with('success', lang('Profil.vehiculeModifie'));
    }

    public function supprimerVehicule(string $id): RedirectResponse
    {
        $idUser = $this->getUserId();

        if ($idUser === null) {
            return redirect()->to(self::PAGE_CONNEXION)->with('error', lang('Profil.connexionRequise'));
        }

        $idVehicule = (int) $id;

        if (! $this->profilService->vehiculeAppartientA($idVehicule, $idUser)) {
            return redirect()->back()->with('error', lang('Profil.vehiculeIntrouvable'));
        }

        if ($this->profilService->vehiculeUtiliseDansTrajet($idVehicule)) {
            return redirect()->back()->with('error', lang('Profil.vehiculeUtilise'));
        }

        if (! $this->profilService->supprimerVehicule($idVehicule, $idUser)) {
            return redirect()->back()->with('error', lang('Profil.vehiculeSupprErreur'));
        }

        return redirect()->back()->with('success', lang('Profil.vehiculeSupprime'));
    }

    public function modifierVehicule(string $id): string
    {
        return view('profil/vehicule_form', ['vehicule' => ['id_vehicule' => $id]]);
    }

    public function avis(): string
    {
        return view('profil/avis', ['avisRecus' => [], 'avisDonnes' => []]);
    }

    public function profilPublic(string $id): string
    {
        return view('profil/public', ['utilisateur' => ['id_user' => $id]]);
    }

    /**
     * Données du formulaire véhicule. « Autre » couleur : on prend le texte saisi.
     *
     * @return array<string, mixed>
     */
    private function vehiculeDuFormulaire(): array
    {
        $vehicule = (array) $this->request->getPost(['marque', 'modele', 'couleur', 'nb_places', 'moteur']);

        if (($vehicule['couleur'] ?? '') === 'Autre') {
            $vehicule['couleur'] = trim((string) $this->request->getPost('couleur_autre'));
        }

        return $vehicule;
    }

    private function getUserId(): ?int
    {
        $session = session();
        $idUser = $session->get('id_user') ?? $session->get('user_id') ?? $session->get('id');

        return is_numeric($idUser) ? (int) $idUser : null;
    }

    private function errorResponse(string $message, int $status): ResponseInterface
    {
        return $this->response
            ->setStatusCode($status)
            ->setBody(esc($message));
    }
}
