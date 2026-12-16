<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\ProfilService;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\HTTP\RedirectResponse;
use Config\Services;

/**
 * Connexion vérifiée par le filtre.
 */
final class Profil extends BaseController
{
    /**
     * html : img() dans la page du profil.
     *
     * @var list<string>
     */
    protected $helpers = ['form', 'html'];

    /**
     * Dossier des photos de profil, relatif à public/.
     */
    private const DOSSIER_PHOTOS = 'uploads/photos';

    private readonly ProfilService $profilService;

    public function __construct()
    {
        $this->profilService = Services::profilService();
    }

    /**
     * Page « Mon profil ».
     */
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
            'editing'     => false,
            'utilisateur' => $profil['utilisateur'],
            'vehicules'   => $profil['vehicules'],
            'preferences' => $profil['preferences'],
        ]);
    }

    public function edit(): ResponseInterface|string
    {
        $idUser = $this->getUserId();

        if ($idUser === null) {
            return redirect()->to('/connexion')->with('error', 'Connectez-vous pour modifier votre profil.');
        }

        $profil = $this->profilService->findById($idUser);

        if ($profil === null) {
            return $this->errorResponse('Profil introuvable.', 404);
        }

        return view('profil/profil', [
            'editing'     => true,
            'utilisateur' => $profil['utilisateur'],
            'vehicules'   => $profil['vehicules'],
            'preferences' => $profil['preferences'],
        ]);
    }

    public function update(): RedirectResponse
    {
        $idUser = $this->getUserId();

        if ($idUser === null) {
            return redirect()->to('/connexion')->with('error', 'Connectez-vous pour modifier votre profil.');
        }

        $rules = [
            'nom'    => 'required|max_length[50]',
            'prenom' => 'required|max_length[50]',
            'email_facultatif' => 'permit_empty|max_length[100]|valid_email',
            // Ces règles passent si aucun fichier n'est envoyé
            'photo'  => 'is_image[photo]|mime_in[photo,image/jpeg,image/png,image/webp]|max_size[photo,2048]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->request->getPost();
        unset($data['photo']);

        $ancienProfil = $this->profilService->findById($idUser);
        $anciennePhoto = $ancienProfil['utilisateur']['photo'] ?? null;

        $fichier = $this->request->getFile('photo');

        if ($fichier !== null && $fichier->isValid() && ! $fichier->hasMoved()) {
            $nom = $fichier->getRandomName();
            $fichier->move(FCPATH . self::DOSSIER_PHOTOS, $nom);
            $data['photo'] = self::DOSSIER_PHOTOS . '/' . $nom;
        } elseif ($this->request->getPost('retirer_photo')) {
            $data['photo'] = null;
        }

        if (! $this->profilService->update($idUser, $data)) {
            if (isset($data['photo'])) {
                $this->supprimerFichierPhoto($data['photo']);
            }

            return redirect()->to('/profil/edit')->with('error', 'Impossible de modifier le profil.');
        }

        if (array_key_exists('photo', $data) && $anciennePhoto !== null) {
            $this->supprimerFichierPhoto($anciennePhoto);
        }

        return redirect()->to('/profil')->with('success', 'Profil mis a jour.');
    }

    public function compte(): string
    {
        return view('profil/compte', ['utilisateur' => []]);
    }

    public function motDePasse(): string
    {
        return view('profil/mot_de_passe');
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

        $rules = [
            'marque'    => 'required|max_length[50]',
            'modele'    => 'required|max_length[50]',
            'couleur'   => 'required|max_length[30]',
            'nb_places' => 'required|is_natural_no_zero|less_than_equal_to[8]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('/profil/vehicules')->withInput()->with('errors', $this->validator->getErrors());
        }

        if (! $this->profilService->ajouterVehicule($idUser, $this->request->getPost(['marque', 'modele', 'couleur', 'nb_places']))) {
            return redirect()->to('/profil/vehicules')->withInput()->with('error', "Impossible d'ajouter le véhicule.");
        }

        return redirect()->to('/profil/vehicules')->with('success', 'Véhicule ajouté.');
    }

    public function mettreAJourVehicule(string $id): RedirectResponse
    {
        $idUser = $this->getUserId();

        if ($idUser === null) {
            return redirect()->to('/connexion')->with('error', 'Connectez-vous pour modifier un véhicule.');
        }

        $idVehicule = (int) $id;

        if (! $this->profilService->vehiculeAppartientA($idVehicule, $idUser)) {
            return redirect()->to('/profil/vehicules')->with('error', 'Véhicule introuvable.');
        }

        $rules = [
            'marque'    => 'required|max_length[50]',
            'modele'    => 'required|max_length[50]',
            'couleur'   => 'required|max_length[30]',
            'nb_places' => 'required|is_natural_no_zero|less_than_equal_to[8]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('/profil/vehicules')->with('errors', $this->validator->getErrors());
        }

        if (! $this->profilService->modifierVehicule($idVehicule, $idUser, $this->request->getPost(['marque', 'modele', 'couleur', 'nb_places']))) {
            return redirect()->to('/profil/vehicules')->with('error', 'Impossible de modifier le véhicule.');
        }

        return redirect()->to('/profil/vehicules')->with('success', 'Véhicule modifié.');
    }

    public function supprimerVehicule(string $id): RedirectResponse
    {
        $idUser = $this->getUserId();

        if ($idUser === null) {
            return redirect()->to('/connexion')->with('error', 'Connectez-vous pour supprimer un véhicule.');
        }

        $idVehicule = (int) $id;

        if (! $this->profilService->vehiculeAppartientA($idVehicule, $idUser)) {
            return redirect()->to('/profil/vehicules')->with('error', 'Véhicule introuvable.');
        }

        if ($this->profilService->vehiculeUtiliseDansTrajet($idVehicule)) {
            return redirect()->to('/profil/vehicules')->with('error', 'Ce véhicule est utilisé dans un trajet et ne peut pas être supprimé.');
        }

        if (! $this->profilService->supprimerVehicule($idVehicule, $idUser)) {
            return redirect()->to('/profil/vehicules')->with('error', 'Impossible de supprimer le véhicule.');
        }

        return redirect()->to('/profil/vehicules')->with('success', 'Véhicule supprimé.');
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

    private function supprimerFichierPhoto(string $chemin): void
    {
        // Ne supprime que les fichiers de notre dossier d'upload
        if (! str_starts_with($chemin, self::DOSSIER_PHOTOS . '/')) {
            return;
        }

        $fichier = FCPATH . self::DOSSIER_PHOTOS . '/' . basename($chemin);

        if (is_file($fichier)) {
            unlink($fichier);
        }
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
