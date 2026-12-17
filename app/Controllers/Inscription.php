<?php

namespace App\Controllers;

use App\Constantes\CleSession;
use App\Constantes\Compte;
use App\Constantes\Notif;
use App\Constantes\Page;
use App\Models\CodeVerificationModel;
use App\Models\PreferenceModel;
use App\Models\UtilisateurModel;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Inscription d'un étudiant et vérification de son adresse par un code envoyé par mail.
 */
class Inscription extends BaseController
{
    public const REGLES = [
        'nom'          => 'required|max_length[' . Compte::NOM_MAX . ']',
        'prenom'       => 'required|max_length[' . Compte::NOM_MAX . ']',
        'sexe'         => 'required|in_list[F,M,N]',
        'email_univ'   => 'required|max_length[' . Compte::EMAIL_MAX . ']|valid_email|regex_match[/@etu\.univ-lehavre\.fr\z/]|correspond_identite[prenom,nom]',
        'mot_de_passe' => Compte::REGLES_MOT_DE_PASSE,
        'confirmation' => 'required|matches[mot_de_passe]',
        'cgu'             => 'in_list[1]',
        'confidentialite' => 'in_list[1]',
    ];

    /** Clés de langue : la validation les traduit. */
    public const MESSAGES = [
        'nom'        => ['required' => 'Inscription.nomRequis'],
        'prenom'     => ['required' => 'Inscription.prenomRequis'],
        'sexe'       => ['required' => 'Inscription.sexeRequis', 'in_list' => 'Inscription.sexeInvalide'],
        'email_univ' => [
            'required'            => 'Inscription.emailRequis',
            'valid_email'         => 'Inscription.emailInvalide',
            'regex_match'         => 'Inscription.emailReserve',
            'correspond_identite' => 'Inscription.emailAutreIdentite',
        ],
        'mot_de_passe' => [
            'required'    => 'Compte.motDePasseRequis',
            'min_length'  => 'Compte.motDePasseTropCourt',
            'max_length'  => 'Compte.motDePasseTropLong',
            'regex_match' => 'Compte.motDePasseFormat',
        ],
        'confirmation' => [
            'required' => 'Compte.confirmationRequise',
            'matches'  => 'Compte.confirmationDifferente',
        ],
        'cgu'             => ['in_list' => 'Inscription.cguRequises'],
        'confidentialite' => ['in_list' => 'Inscription.confidentialiteRequise'],
    ];

    public function index(): string
    {
        return $this->formulaire();
    }

    public function creer(): RedirectResponse|string
    {
        $donnees = [];

        foreach (array_keys(self::REGLES) as $champ) {
            $donnees[$champ] = $this->champ($champ);
        }

        $donnees['email_univ'] = strtolower(trim($donnees['email_univ']));

        if (! $this->validateData($donnees, self::REGLES, self::MESSAGES)) {
            return $this->formulaire($donnees, $this->validator?->getErrors() ?? []);
        }

        $utilisateurs = new UtilisateurModel();

        if ($utilisateurs->where(['email_univ' => $donnees['email_univ'], 'est_verifie' => true])->first() !== null) {
            return $this->formulaire($donnees, [lang('Inscription.compteExistant')]);
        }

        if (! $this->envoiAutorise($donnees['email_univ'])) {
            return $this->formulaire($donnees, [lang('Inscription.tropDeCodes')]);
        }

        $compte = [
            'nom'          => $donnees['nom'],
            'prenom'       => $donnees['prenom'],
            'sexe'         => $donnees['sexe'],
            'email_univ'   => $donnees['email_univ'],
            'mot_de_passe' => password_hash($donnees['mot_de_passe'], PASSWORD_DEFAULT),
            'date_acceptation_cgu' => date('Y-m-d H:i:s'),
        ];

        $idUser = (int) ($utilisateurs->where('email_univ', $donnees['email_univ'])->findColumn('id_user')[0] ?? 0);

        $db = db_connect();
        $db->transStart();

        if ($idUser === 0) {
            $compte['id_pref'] = (int) (new PreferenceModel())->insert(['pmr' => false]);
            $idUser            = (int) $utilisateurs->insert($compte);
        } else {
            $utilisateurs->update($idUser, $compte);
        }

        $code = (new CodeVerificationModel())->creer($idUser);
        $db->transComplete();

        return $this->envoyer($donnees['email_univ'], $code);
    }

    public function code(): RedirectResponse|string
    {
        if (session(CleSession::ID_CODE) === null) {
            return redirect()->to(Page::INSCRIPTION);
        }

        return view('inscription/code');
    }

    public function verifier(): RedirectResponse|string
    {
        $idCode = session(CleSession::ID_CODE);

        if ($idCode === null) {
            return redirect()->to(Page::INSCRIPTION);
        }

        $idUser = (new CodeVerificationModel())->verifier((int) $idCode, trim($this->champ('code')));

        if ($idUser === null) {
            return redirect()->to(Page::INSCRIPTION_CODE)->with(Notif::ERREUR, lang('Inscription.codeIncorrect'));
        }

        (new UtilisateurModel())->builder()->where('id_user', $idUser)->update(['est_verifie' => true]);
        session()->remove(CleSession::ID_CODE);

        return view('inscription/termine');
    }

    public function renvoyer(): RedirectResponse
    {
        $codes = new CodeVerificationModel();
        $ligne = $codes->find((int) session(CleSession::ID_CODE));

        if ($ligne === null) {
            return redirect()->to(Page::INSCRIPTION);
        }

        $utilisateur = (new UtilisateurModel())->find($ligne['id_user']);

        if ($utilisateur === null) {
            return redirect()->to(Page::INSCRIPTION);
        }

        if (! $this->envoiAutorise($utilisateur['email_univ'])) {
            return redirect()->to(Page::INSCRIPTION_CODE)->with(Notif::ERREUR, lang('Inscription.tropDeCodes'));
        }

        return $this->envoyer($utilisateur['email_univ'], $codes->creer((int) $ligne['id_user']));
    }

    /**
     * @param array<string, string>    $donnees
     * @param array<int|string, string> $erreurs
     */
    private function formulaire(array $donnees = [], array $erreurs = []): string
    {
        return view('inscription/formulaire', ['donnees' => $donnees, 'erreurs' => $erreurs]);
    }

    private function envoiAutorise(string $adresse): bool
    {
        return service('throttler')->check('code_' . md5($adresse), Compte::ENVOIS_PAR_HEURE, HOUR);
    }

    /**
     * @param array{id: int, code: string} $code
     */
    private function envoyer(string $adresse, array $code): RedirectResponse
    {
        session()->set(CleSession::ID_CODE, $code['id']);

        $email = service('email');
        $email->setTo($adresse);
        $email->setSubject(lang('Inscription.mailObjet'));
        $email->setMessage(lang('Inscription.mailTexte', [
            'code'    => $code['code'],
            'minutes' => intdiv(CodeVerificationModel::DUREE, MINUTE),
        ]));

        if (! $email->send(false)) {
            log_message('error', 'Envoi du code de vérification impossible : ' . $email->printDebugger([]));

            return redirect()->to(Page::INSCRIPTION_CODE)->with(Notif::ERREUR, lang('Inscription.codeNonEnvoye'));
        }

        return redirect()->to(Page::INSCRIPTION_CODE)->with(Notif::SUCCES, lang('Inscription.codeEnvoye', ['adresse' => $adresse]));
    }
}
