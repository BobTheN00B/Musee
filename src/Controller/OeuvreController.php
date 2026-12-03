<?php

namespace App\Controller;

use App\Entity\Oeuvre;
use App\Repository\OeuvreRepository;
use App\Repository\TypeOeuvreRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class OeuvreController extends AbstractController
{
    #[Route('/oeuvres', name: 'app_oeuvre_index', methods: ['GET'])]
    public function index(Request $request, OeuvreRepository $oeuvres, TypeOeuvreRepository $types): Response
    {
        $query = trim((string) $request->query->get('q', ''));
        $typeId = $request->query->getInt('type') ?: null;
        $page = max(1, $request->query->getInt('page', 1));
        $perPage = 9;
        $all = $oeuvres->search($query ?: null, $typeId);
        $totalPages = max(1, (int) ceil(count($all) / $perPage));
        $page = min($page, $totalPages);

        return $this->render('oeuvre/index.html.twig', [
            'oeuvres' => array_slice($all, ($page - 1) * $perPage, $perPage),
            'types' => $types->findAll(),
            'query' => $query,
            'selectedType' => $typeId,
            'page' => $page,
            'totalPages' => $totalPages,
        ]);
    }

    #[Route('/oeuvres/{id}', name: 'app_oeuvre_show', methods: ['GET'])]
    public function show(Oeuvre $oeuvre, OeuvreRepository $oeuvres): Response
    {
        $linked = $oeuvres->search(null, $oeuvre->getTypeOeuvre()?->getId(), 4);
        $linked = array_values(array_filter($linked, static fn (Oeuvre $item) => $item->getId() !== $oeuvre->getId()));

        return $this->render('oeuvre/show.html.twig', [
            'oeuvre' => $oeuvre,
            'linked' => array_slice($linked, 0, 3),
        ]);
    }
}
