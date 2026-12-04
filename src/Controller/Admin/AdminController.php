<?php

namespace App\Controller\Admin;

use App\Entity\Utilisateur;
use App\Form\UtilisateurAdminFormType;
use App\Repository\ArtisteRepository;
use App\Repository\OeuvreRepository;
use App\Repository\TypeOeuvreRepository;
use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[Route('/admin')]
#[IsGranted('ROLE_ADMIN')]
class AdminController extends AbstractController
{
    #[Route('', name: 'admin_dashboard')]
    public function dashboard(OeuvreRepository $oeuvres, UtilisateurRepository $users, ArtisteRepository $artistes, TypeOeuvreRepository $types): Response
    {
        return $this->render('admin/dashboard.html.twig', [
            'oeuvreCount' => count($oeuvres->findAll()),
            'artisteCount' => count($artistes->findAll()),
            'typeCount' => count($types->findAll()),
            'userCount' => count($users->findAll()),
        ]);
    }

    #[Route('/utilisateurs', name: 'admin_utilisateur_index')]
    public function users(UtilisateurRepository $users): Response
    {
        return $this->render('admin/utilisateur/index.html.twig', ['users' => $users->findAll()]);
    }

    #[Route('/utilisateurs/nouveau', name: 'admin_utilisateur_new')]
    public function newUser(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $passwordHasher): Response
    {
        $user = new Utilisateur();
        $form = $this->createForm(UtilisateurAdminFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $plainPassword = $form->get('plainPassword')->getData();
            $user->setPassword($passwordHasher->hashPassword($user, $plainPassword));
            $em->persist($user);
            $em->flush();
            $this->addFlash('success', 'Utilisateur créé avec succès.');
            return $this->redirectToRoute('admin_utilisateur_index');
        }

        return $this->render('admin/utilisateur/form.html.twig', [
            'form' => $form,
            'user' => $user,
        ]);
    }

    #[Route('/utilisateurs/{id}/modifier', name: 'admin_utilisateur_edit')]
    public function editUser(Utilisateur $user, Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $passwordHasher): Response
    {
        $form = $this->createForm(UtilisateurAdminFormType::class, $user, ['password_required' => false]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $plainPassword = $form->get('plainPassword')->getData();
            if (is_string($plainPassword) && $plainPassword !== '') {
                $user->setPassword($passwordHasher->hashPassword($user, $plainPassword));
            }
            $em->flush();
            $this->addFlash('success', 'Utilisateur mis à jour.');
            return $this->redirectToRoute('admin_utilisateur_index');
        }

        return $this->render('admin/utilisateur/form.html.twig', [
            'form' => $form,
            'user' => $user,
        ]);
    }

    #[Route('/utilisateurs/{id}/supprimer', name: 'admin_utilisateur_delete', methods: ['POST'])]
    public function deleteUser(Utilisateur $user, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete-utilisateur-'.$user->getId(), (string) $request->request->get('_token'))) {
            if ($user === $this->getUser()) {
                $this->addFlash('error', 'Vous ne pouvez pas supprimer votre propre compte administrateur.');
            } else {
                $em->remove($user);
                $em->flush();
                $this->addFlash('success', 'Utilisateur supprimé.');
            }
        }
        return $this->redirectToRoute('admin_utilisateur_index');
    }
}
