<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class LogoutController extends BaseController
{
    public function index()
    {
        // Cerrar sesión usando Myth:Auth
        $authentication = service('authentication');
        $authentication->logout();

        // Mostrar mensaje de despedida
        return redirect()->to('/goodbye');
    }
}