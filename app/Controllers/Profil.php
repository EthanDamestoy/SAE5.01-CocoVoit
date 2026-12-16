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
            'photo'  => 'permit_empty|max_length[255]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        if (! $this->profilService->update($idUser, $this->request->getPost())) {
            return redirect()->to('/profil/edit')->with('error', 'Impossible de modifier le profil.');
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

    public function vehicules(): string
    {
        return view('profil/vehicules', ['vehicules' => []]);
    }

    public function ajouterVehicule(): string
    {
        return view('profil/vehicule_form');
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
