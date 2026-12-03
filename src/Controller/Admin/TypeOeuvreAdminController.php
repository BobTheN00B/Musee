<?php

namespace App\Controller\Admin;

use App\Entity\TypeOeuvre;
use App\Form\TypeOeuvreFormType;
use App\Repository\TypeOeuvreRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/types')]
#[IsGranted('ROLE_ADMIN')]
class TypeOeuvreAdminController extends AbstractController
{
    #[Route('', name: 'admin_type_index')]
    public function index(TypeOeuvreRepository $repo): Response { return $this->render('admin/type/index.html.twig', ['types' => $repo->findAll()]); }

    #[Route('/nouveau', name: 'admin_type_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $type = new TypeOeuvre(); $form = $this->createForm(TypeOeuvreFormType::class, $type); $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) { $em->persist($type); $em->flush(); return $this->redirectToRoute('admin_type_index'); }
        return $this->render('admin/type/form.html.twig', ['form' => $form, 'type' => $type]);
    }

    #[Route('/{id}/modifier', name: 'admin_type_edit')]
    public function edit(TypeOeuvre $type, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(TypeOeuvreFormType::class, $type); $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) { $em->flush(); return $this->redirectToRoute('admin_type_index'); }
        return $this->render('admin/type/form.html.twig', ['form' => $form, 'type' => $type]);
    }

    #[Route('/{id}/supprimer', name: 'admin_type_delete', methods: ['POST'])]
    public function delete(TypeOeuvre $type, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete-type-'.$type->getId(), (string) $request->request->get('_token'))) { $em->remove($type); $em->flush(); }
        return $this->redirectToRoute('admin_type_index');
    }
}
