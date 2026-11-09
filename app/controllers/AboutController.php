<?php

require_once __DIR__ . '/PublicController.php';

class AboutController extends PublicController
{
    /**
     * Página "Sobre Nós": apresentação do projeto e da equipa.
     */
    public function index(): void
    {
        $this->render('about/index');
    }
}