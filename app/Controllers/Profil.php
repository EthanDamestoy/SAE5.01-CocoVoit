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
            return redirect()->to('/connexion')->with('error', 'Connectez-vous pour consulter votre profil.');
        }

        $profil = $this->profilService->findById($idUser);

        if ($profil === null) {
            return $this->errorResponse('Profil introuvable.', 404);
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
            return redirect()->to('/connexion')->with('error', 'Connectez-vous pour modifier votre profil.');
        }

        // Ces règles passent si aucun fichier n'est envoyé
        if (! $this->validate(['photo' => 'is_image[photo]|mime_in[photo,image/jpeg,image/png,image/webp]|max_size[photo,2048]'])) {
            return redirect()->to('/profil')->with('errors', $this->validator->getErrors())->with('modal', 'photo-modifier');
        }

        // La photo est stockée en base64 (data URI) dans utilisateur.photo
        $fichier = $this->request->getFile('photo');

        if ($fichier !== null && $fichier->isValid()) {
            $photo = 'data:' . $fichier->getMimeType() . ';base64,' . base64_encode((string) file_get_contents($fichier->getTempName()));
        } elseif ($this->request->getPost('retirer_photo')) {
            $photo = null;
        } else {
            return redirect()->to('/profil');
        }

        if (! $this->profilService->setPhoto($idUser, $photo)) {
            return redirect()->to('/profil')->with('error', 'Impossible de modifier la photo.');
        }

        return redirect()->to('/profil')->with('success', $photo === null ? 'Photo retirée.' : 'Photo mise à jour.');
    }

    public function preferences(): RedirectResponse
    {
        $idUser = $this->getUserId();

        if ($idUser === null) {
            return redirect()->to('/connexion')->with('error', 'Connectez-vous pour modifier vos préférences.');
        }

        if (! $this->profilService->updatePreferences($idUser, (array) $this->request->getPost())) {
            return redirect()->to('/profil')->with('error', 'Impossible de modifier les préférences.');
        }

        return redirect()->to('/profil')->with('success', 'Préférences mises à jour.');
    }

    public function basculerAnonyme(): RedirectResponse
    {
        $idUser = $this->getUserId();

        if ($idUser === null) {
            return redirect()->to('/connexion')->with('error', 'Connectez-vous pour modifier votre profil.');
        }

        $anonyme = (bool) $this->request->getPost('est_anonyme');

        if (! $this->profilService->setAnonyme($idUser, $anonyme)) {
            return redirect()->to('/profil')->with('error', 'Impossible de modifier le mode anonyme.');
        }

        return redirect()->to('/profil')->with('success', $anonyme ? 'Mode anonyme activé.' : 'Mode anonyme désactivé.');
    }

    public function modifierEmail(): RedirectResponse
    {
        $idUser = $this->getUserId();

        if ($idUser === null) {
            return redirect()->to('/connexion')->with('error', 'Connectez-vous pour modifier votre profil.');
        }

        if (! $this->validate(['email_facultatif' => 'permit_empty|max_length[100]|valid_email'])) {
            return redirect()->to('/profil#compte')->withInput()->with('errors', $this->validator->getErrors())->with('modal', 'email-modifier');
        }

        if (! $this->profilService->setEmailFacultatif($idUser, (string) $this->request->getPost('email_facultatif'))) {
            return redirect()->to('/profil#compte')->with('error', "Impossible de modifier l'email secondaire.");
        }

        return redirect()->to('/profil#compte')->with('success', 'Email secondaire mis à jour.');
    }

    public function changerMotDePasse(): RedirectResponse
    {
        $idUser = $this->getUserId();

        if ($idUser === null) {
            return redirect()->to('/connexion')->with('error', 'Connectez-vous pour changer votre mot de passe.');
        }

        // Mêmes exigences qu'à l'inscription
        $rules = [
            'mot_de_passe_actuel'  => 'required',
            'nouveau_mot_de_passe' => [
                'rules'  => 'required|min_length[10]|max_length[72]|regex_match[/\A(?=.*\p{Ll})(?=.*\p{Lu})(?=.*\d)/su]',
                'errors' => [
                    'min_length'  => 'Le mot de passe doit faire au moins 10 caractères.',
                    'regex_match' => 'Le mot de passe doit contenir une minuscule, une majuscule et un chiffre.',
                ],
            ],
            'confirmation' => [
                'rules'  => 'required|matches[nouveau_mot_de_passe]',
                'errors' => ['matches' => 'La confirmation ne correspond pas au nouveau mot de passe.'],
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('/profil#compte')->with('errors', $this->validator->getErrors())->with('modal', 'mot-de-passe');
        }

        $change = $this->profilService->changerMotDePasse(
            $idUser,
            (string) $this->request->getPost('mot_de_passe_actuel'),
            (string) $this->request->getPost('nouveau_mot_de_passe'),
        );

        if (! $change) {
            return redirect()->to('/profil#compte')->with('error', 'Mot de passe actuel incorrect.')->with('modal', 'mot-de-passe');
        }

        return redirect()->to('/profil#compte')->with('success', 'Mot de passe modifié.');
    }

    public function vehicules(): ResponseInterface|string
    {
        $idUser = $this->getUserId();

        if ($idUser === null) {
            return redirect()->to('/connexion')->with('error', 'Connectez-vous pour gérer vos véhicules.');
        }

        return view('profil/vehicules', ['vehicules' => $this->profilService->findVehicules($idUser)]);
    }

    public function ajouterVehicule(): RedirectResponse
    {
        $idUser = $this->getUserId();

        if ($idUser === null) {
            return redirect()->to('/connexion')->with('error', 'Connectez-vous pour ajouter un véhicule.');
        }

        $vehicule = $this->vehiculeDuFormulaire();

        if (! $this->validateData($vehicule, self::REGLES_VEHICULE)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors())->with('modal', 'vehicule-ajouter');
        }

        if (! $this->profilService->ajouterVehicule($idUser, $vehicule)) {
            return redirect()->back()->withInput()->with('error', "Impossible d'ajouter le véhicule.");
        }

        return redirect()->back()->with('success', 'Véhicule ajouté.');
    }

    public function mettreAJourVehicule(string $id): RedirectResponse
    {
        $idUser = $this->getUserId();

        if ($idUser === null) {
            return redirect()->to('/connexion')->with('error', 'Connectez-vous pour modifier un véhicule.');
        }

        $idVehicule = (int) $id;

        if (! $this->profilService->vehiculeAppartientA($idVehicule, $idUser)) {
            return redirect()->back()->with('error', 'Véhicule introuvable.');
        }

        $vehicule = $this->vehiculeDuFormulaire();

        if (! $this->validateData($vehicule, self::REGLES_VEHICULE)) {
            return redirect()->back()->with('errors', $this->validator->getErrors())->with('modal', 'vehicule-modifier-' . $idVehicule);
        }

        if (! $this->profilService->modifierVehicule($idVehicule, $idUser, $vehicule)) {
            return redirect()->back()->with('error', 'Impossible de modifier le véhicule.');
        }

        return redirect()->back()->with('success', 'Véhicule modifié.');
    }

    public function supprimerVehicule(string $id): RedirectResponse
    {
        $idUser = $this->getUserId();

        if ($idUser === null) {
            return redirect()->to('/connexion')->with('error', 'Connectez-vous pour supprimer un véhicule.');
        }

        $idVehicule = (int) $id;

        if (! $this->profilService->vehiculeAppartientA($idVehicule, $idUser)) {
            return redirect()->back()->with('error', 'Véhicule introuvable.');
        }

        if ($this->profilService->vehiculeUtiliseDansTrajet($idVehicule)) {
            return redirect()->back()->with('error', 'Ce véhicule est utilisé dans un trajet et ne peut pas être supprimé.');
        }

        if (! $this->profilService->supprimerVehicule($idVehicule, $idUser)) {
            return redirect()->back()->with('error', 'Impossible de supprimer le véhicule.');
        }

        return redirect()->back()->with('success', 'Véhicule supprimé.');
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
