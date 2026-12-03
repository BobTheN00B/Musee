<?php

namespace App\Controller;

use App\Entity\Artiste;
use App\Repository\ArtisteRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ArtisteController extends AbstractController
{
    #[Route('/artistes', name: 'app_artiste_index')]
    public function index(ArtisteRepository $artistes): Response
    {
        return $this->render('artiste/index.html.twig', ['artistes' => $artistes->findAll()]);
    }

    #[Route('/artistes/{id}', name: 'app_artiste_show')]
    public function show(Artiste $artiste): Response
    {
        return $this->render('artiste/show.html.twig', ['artiste' => $artiste]);
    }
}
