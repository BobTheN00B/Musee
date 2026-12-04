<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class LithaDemoController extends AbstractController
{
    #[Route('/defi-litha', name: 'app_litha_demo')]
    public function index(): Response
    {
        return $this->render('litha/demo.html.twig');
    }
}
