<?php

namespace App\Controller\Admin;

use App\Entity\Artiste;
use App\Form\ArtisteFormType;
use App\Repository\ArtisteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/artistes')]
#[IsGranted('ROLE_ADMIN')]
class ArtisteAdminController extends AbstractController
{
    #[Route('', name: 'admin_artiste_index')]
    public function index(ArtisteRepository $repo): Response { return $this->render('admin/artiste/index.html.twig', ['artistes' => $repo->findAll()]); }

    #[Route('/nouveau', name: 'admin_artiste_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $artiste = new Artiste(); $form = $this->createForm(ArtisteFormType::class, $artiste); $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) { $em->persist($artiste); $em->flush(); $this->addFlash('success', 'Créateur ajouté.'); return $this->redirectToRoute('admin_artiste_index'); }
        return $this->render('admin/artiste/form.html.twig', ['form' => $form, 'artiste' => $artiste]);
    }

    #[Route('/{id}/modifier', name: 'admin_artiste_edit')]
    public function edit(Artiste $artiste, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(ArtisteFormType::class, $artiste); $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) { $em->flush(); $this->addFlash('success', 'Créateur mis à jour.'); return $this->redirectToRoute('admin_artiste_index'); }
        return $this->render('admin/artiste/form.html.twig', ['form' => $form, 'artiste' => $artiste]);
    }

    #[Route('/{id}/supprimer', name: 'admin_artiste_delete', methods: ['POST'])]
    public function delete(Artiste $artiste, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete-artiste-'.$artiste->getId(), (string) $request->request->get('_token'))) { $em->remove($artiste); $em->flush(); }
        return $this->redirectToRoute('admin_artiste_index');
    }
}
