<?php

namespace App\Controllers;

use App\Models\CodeVerificationModel;
use App\Models\PreferenceModel;
use App\Models\UtilisateurModel;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Inscription d'un étudiant et vérification de son adresse par un code envoyé par mail.
 */
class Inscription extends BaseController
{
    private const ENVOIS_PAR_HEURE = 5;

    public const REGLES = [
        'nom'          => 'required|max_length[50]',
        'prenom'       => 'required|max_length[50]',
        'sexe'         => 'required|in_list[F,M,N]',
        'email_univ'   => 'required|max_length[100]|valid_email|regex_match[/@etu\.univ-lehavre\.fr\z/]|correspond_identite[prenom,nom]',
        'mot_de_passe' => 'required|min_length[8]|max_length[72]|regex_match[/\A(?=.*\p{Ll})(?=.*\p{Lu})(?=.*\d)/su]',
        'confirmation' => 'required|matches[mot_de_passe]',
        'cgu'             => 'in_list[1]',
        'confidentialite' => 'in_list[1]',
    ];

    public const MESSAGES = [
        'nom'        => ['required' => 'Le nom est obligatoire.'],
        'prenom'     => ['required' => 'Le prénom est obligatoire.'],
        'sexe'       => ['required' => 'Le sexe est obligatoire.', 'in_list' => 'Le sexe est invalide.'],
        'email_univ' => [
            'required'            => 'L\'adresse mail est obligatoire.',
            'valid_email'         => 'L\'adresse mail est invalide.',
            'regex_match'         => 'Inscription réservée aux adresses @etu.univ-lehavre.fr',
            'correspond_identite' => 'L\'adresse ne correspond pas au prénom et au nom saisis.',
        ],
        'mot_de_passe' => [
            'required'    => 'Le mot de passe est obligatoire.',
            'min_length'  => 'Le mot de passe doit faire au moins 8 caractères.',
            'max_length'  => 'Le mot de passe est trop long.',
            'regex_match' => 'Le mot de passe doit contenir une minuscule, une majuscule et un chiffre.',
        ],
        'confirmation' => [
            'required' => 'Confirme ton mot de passe.',
            'matches'  => 'Les deux mots de passe sont différents.',
        ],
        'cgu'             => ['in_list' => 'Tu dois accepter les conditions générales d\'utilisation.'],
        'confidentialite' => ['in_list' => 'Tu dois accepter la politique de confidentialité.'],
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
            return $this->formulaire($donnees, ['Un compte existe déjà avec cette adresse.']);
        }

        if (! $this->envoiAutorise($donnees['email_univ'])) {
            return $this->formulaire($donnees, ['Trop de codes demandés, réessaie plus tard.']);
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
        if (session('id_code') === null) {
            return redirect()->to('inscription');
        }

        return view('inscription/code');
    }

    public function verifier(): RedirectResponse|string
    {
        $idCode = session('id_code');

        if ($idCode === null) {
            return redirect()->to('inscription');
        }

        $idUser = (new CodeVerificationModel())->verifier((int) $idCode, trim($this->champ('code')));

        if ($idUser === null) {
            return redirect()->to('inscription/code')->with('message', 'Code incorrect ou expiré.');
        }

        (new UtilisateurModel())->builder()->where('id_user', $idUser)->update(['est_verifie' => true]);
        session()->remove('id_code');

        return view('inscription/termine');
    }

    public function renvoyer(): RedirectResponse
    {
        $codes = new CodeVerificationModel();
        $ligne = $codes->find((int) session('id_code'));

        if ($ligne === null) {
            return redirect()->to('inscription');
        }

        $utilisateur = (new UtilisateurModel())->find($ligne['id_user']);

        if ($utilisateur === null) {
            return redirect()->to('inscription');
        }

        if (! $this->envoiAutorise($utilisateur['email_univ'])) {
            return redirect()->to('inscription/code')->with('message', 'Trop de codes demandés, réessaie plus tard.');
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
        return service('throttler')->check('code_' . md5($adresse), self::ENVOIS_PAR_HEURE, HOUR);
    }

    /**
     * @param array{id: int, code: string} $code
     */
    private function envoyer(string $adresse, array $code): RedirectResponse
    {
        session()->set('id_code', $code['id']);

        $email = service('email');
        $email->setTo($adresse);
        $email->setSubject('Ton code de vérification CocoVoit');
        $email->setMessage(
            "Ton code de vérification CocoVoit : {$code['code']}\n\n"
            . 'Il est valable ' . intdiv(CodeVerificationModel::DUREE, MINUTE) . " minutes.\n"
            . "Si tu n'as pas demandé d'inscription, ignore ce message.\n",
        );

        if (! $email->send(false)) {
            log_message('error', 'Envoi du code de vérification impossible : ' . $email->printDebugger([]));

            return redirect()->to('inscription/code')->with('message', 'Le mail n\'a pas pu être envoyé, réessaie.');
        }

        return redirect()->to('inscription/code')->with('message', 'Code envoyé à ' . $adresse);
    }
}
