<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class LithaExpressoController extends AbstractController
{
    #[Route('/litha', name: 'app_litha_expresso')]
    public function index(): Response
    {
        return $this->render('litha_expresso/index.html.twig', [
            'controller_name' => 'LithaExpressoController',
        ]);
    }
}
