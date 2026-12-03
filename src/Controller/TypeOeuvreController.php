<?php

namespace App\Controller;

use App\Entity\TypeOeuvre;
use App\Repository\TypeOeuvreRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class TypeOeuvreController extends AbstractController
{
    #[Route('/salles', name: 'app_type_index')]
    public function index(TypeOeuvreRepository $types): Response
    {
        return $this->render('type_oeuvre/index.html.twig', ['types' => $types->findAll()]);
    }

    #[Route('/salles/{id}', name: 'app_type_show')]
    public function show(TypeOeuvre $type): Response
    {
        return $this->render('type_oeuvre/show.html.twig', ['type' => $type]);
    }
}
