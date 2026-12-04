<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CapgeminiController extends AbstractController
{
    #[Route('/defi-capgemini', name: 'app_capgemini')]
    public function index(): Response
    {
        return $this->render('capgemini/index.html.twig');
    }
}
