<?php

class JournalistController extends Controller
{
    /**
     * Apresenta o painel do jornalista.
     */
    public function dashboard(): void
    {
        // Apenas jornalistas podem aceder
        $this->requireRole('journalist');

        // Carregar o dashboard
        $this->view('journalist/dashboard');
    }
}