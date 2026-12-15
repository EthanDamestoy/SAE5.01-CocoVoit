<?php

namespace App\Controllers;

use App\Models\UtilisateurModel;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * CGU, politique de confidentialité et leur acceptation obligatoire.
 */
class Legal extends BaseController
{
    public function cgu(): string
    {
        return view('legal/cgu');
    }

    public function confidentialite(): string
    {
        return view('legal/confidentialite');
    }

    public function acceptation(): string
    {
        return view('legal/acceptation');
    }

    public function accepter(): RedirectResponse
    {
        if ($this->request->getPost('cgu') !== '1' || $this->request->getPost('confidentialite') !== '1') {
            return redirect()->to('acceptation')->with('message', 'Tu dois accepter les deux documents pour continuer.');
        }

        (new UtilisateurModel())->builder()
            ->where('id_user', (int) session('id_user'))
            ->where('date_acceptation_cgu', null)
            ->update(['date_acceptation_cgu' => date('Y-m-d H:i:s')]);

        return redirect()->to('/');
    }
}
