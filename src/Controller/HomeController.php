<?php

namespace App\Controller;

use App\Repository\OeuvreRepository;
use App\Repository\TypeOeuvreRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(OeuvreRepository $oeuvres, TypeOeuvreRepository $types): Response
    {
        return $this->render('home/index.html.twig', [
            'oeuvres' => $oeuvres->search(null, null, 6),
            'types' => $types->findAll(),
        ]);
    }

    #[Route('/a-propos', name: 'app_about')]
    public function about(): Response
    {
        return $this->render('home/about.html.twig');
    }

    #[Route('/surprends-moi', name: 'app_random')]
    public function random(OeuvreRepository $oeuvres): Response
    {
        $oeuvre = $oeuvres->findRandom();
        if (!$oeuvre) {
            throw $this->createNotFoundException('Aucune œuvre n’est encore exposée.');
        }
        return $this->redirectToRoute('app_oeuvre_show', ['id' => $oeuvre->getId()]);
    }
}
