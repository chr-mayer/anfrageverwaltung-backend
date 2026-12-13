<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class CsrfController extends BaseController
{
    public function token()
    {
        return $this->response->setJSON([
            'token' => csrf_hash(),
            'header' => config('Security')->headerName, // z.B. 'X-CSRF-TOKEN'
            'name' => csrf_token(),
        ]);
    }
}
