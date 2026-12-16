<?php

namespace App\Controllers;

class Trajets extends BaseController
{
    public function index(): string
    {
        return view('trajets');
    }
}
