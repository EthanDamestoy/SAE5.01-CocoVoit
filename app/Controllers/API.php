<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;
use App\Services\TrajetsService;

class API extends BaseController
{
    use ResponseTrait;
    
    public function getTrajet() : ResponseInterface
    {
        return $this->respond(['data' => TrajetsService::GetPath(0.0, 0.0, 0.0, 0.0)]);
    }
}
