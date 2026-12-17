<?php

namespace App\Controllers;

/**
 * CGU et politique de confidentialité, acceptées à l'inscription.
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
}
