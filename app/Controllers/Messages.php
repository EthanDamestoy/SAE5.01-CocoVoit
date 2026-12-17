<?php

namespace App\Controllers;

use App\Constantes\CleSession;
use App\Constantes\Notif;
use App\Constantes\Page;
use App\Models\MessageModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Discussions de groupe des trajets. Connexion vérifiée par le filtre.
 */
class Messages extends BaseController
{
    public function index(): string
    {
        return view('messages/index', [
            'titre'       => 'Messages',
            'discussions' => model(MessageModel::class)->discussions($this->idUser()),
        ]);
    }

    public function discussion(string $idTrajet): string
    {
        $trajet = $this->trajet($idTrajet);

        return view('messages/discussion', [
            'titre'    => 'Discussion',
            'trajet'   => $trajet,
            'messages' => model(MessageModel::class)->duTrajet((int) $trajet['id_trajet']),
            'idUser'   => $this->idUser(),
        ]);
    }

    /**
     * Messages arrivés après ?apres=ID : appelé régulièrement par la page de discussion.
     */
    public function nouveaux(string $idTrajet): string
    {
        $trajet = $this->trajet($idTrajet);
        $apres  = $this->request->getGet('apres');
        $apres  = is_string($apres) && preg_match('/^\d{1,9}$/', $apres) === 1 ? (int) $apres : 0;

        return view('messages/_liste', [
            'trajet'   => $trajet,
            'messages' => model(MessageModel::class)->duTrajet((int) $trajet['id_trajet'], $apres),
            'idUser'   => $this->idUser(),
        ], ['debug' => false]);
    }

    public function envoyer(string $idTrajet): RedirectResponse
    {
        $trajet = $this->trajet($idTrajet);
        $retour = Page::DISCUSSION . $trajet['id_trajet'];

        // Le navigateur envoie \r\n mais compte un seul caractère par saut de ligne
        $contenu = trim(str_replace("\r\n", "\n", $this->champ('contenu')));

        if ($contenu === '') {
            return redirect()->to($retour)->with(Notif::ERREUR, lang('Messages.vide'));
        }

        if (mb_strlen($contenu) > MessageModel::LONGUEUR_MAX) {
            return redirect()->to($retour)->withInput()
                ->with(Notif::ERREUR, lang('Messages.tropLong', ['max' => MessageModel::LONGUEUR_MAX]));
        }

        model(MessageModel::class)->insert([
            'contenu'       => $contenu,
            'date_envoi'    => date('Y-m-d H:i:s'),
            'id_expediteur' => $this->idUser(),
            'id_trajet'     => (int) $trajet['id_trajet'],
        ]);

        return redirect()->to($retour);
    }

    /**
     * Même réponse que le trajet soit inexistant ou interdit à l'utilisateur.
     *
     * @return array<string, mixed>
     */
    private function trajet(string $idTrajet): array
    {
        // Au-delà de 9 chiffres, l'identifiant peut dépasser un INT PostgreSQL
        $trajet = strlen($idTrajet) > 9
            ? null
            : model(MessageModel::class)->discussion((int) $idTrajet, $this->idUser());

        return $trajet ?? throw PageNotFoundException::forPageNotFound(lang('Messages.introuvable'));
    }

    private function idUser(): int
    {
        return (int) session(CleSession::ID_USER);
    }
}
