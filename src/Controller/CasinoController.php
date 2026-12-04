<?php

namespace App\Controller;

use App\Repository\OeuvreRepository;
use App\Repository\TypeOeuvreRepository;
use App\Service\RouletteCulturelleService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CasinoController extends AbstractController
{
    #[Route('/casino', name: 'app_casino', methods: ['GET'])]
    public function index(
        Request $request,
        TypeOeuvreRepository $types,
        OeuvreRepository $oeuvres
    ): Response {
        $session = $request->getSession();

        $collection = $session->get('casino_collection', []);

        $resultatId = $session->get('casino_resultat');

        $resultat = $resultatId
            ? $oeuvres->find($resultatId)
            : null;

        if ($resultat && !$resultat->isExiste()) {
            $resultat = null;
        }

        return $this->render('casino/index.html.twig', [
            'types' => $types->findAll(),
            'jetons' => $session->get('casino_jetons', 0),
            'collection' => $collection,
            'total' => count($oeuvres->search(null, null)),
            'resultat' => $resultat,
            'cartes' => $collection
                ? $oeuvres->findBy([
                    'id' => $collection,
                    'existe' => true
                ])
                : [],
        ]);
    }

    #[Route('/casino/tirage', name: 'app_casino_tirage', methods: ['POST'])]
    public function tirage(
        Request $request,
        RouletteCulturelleService $roulette
    ): Response {
        if (!$this->isCsrfTokenValid(
            'casino_tirage',
            $request->request->get('_token')
        )) {
            throw $this->createAccessDeniedException();
        }

        $session = $request->getSession();

        $collection = $session->get('casino_collection', []);

        $typeId = $request->request->getInt('type') ?: null;

        $oeuvre = $roulette->tirer($typeId, $collection);

        if (!$oeuvre) {
            $this->addFlash(
                'warning',
                'Aucune invention disponible dans cette salle.'
            );

            return $this->redirectToRoute('app_casino');
        }

        $id = $oeuvre->getId();

        if (!in_array($id, $collection, true)) {
            $collection[] = $id;

            $jetons = $session->get('casino_jetons', 0) + 10;

            $session->set('casino_jetons', $jetons);
            $session->set('casino_collection', $collection);

            $this->addFlash(
                'success',
                'Nouvelle invention découverte ! +10 jetons culturels.'
            );
        } else {
            $this->addFlash(
                'success',
                'Vous retrouvez une invention de votre collection.'
            );
        }

        $session->set('casino_resultat', $id);

        return $this->redirectToRoute('app_casino');
    }
}