<?php

namespace App\Controller\Admin;

use App\Repository\OeuvreRepository;
use App\Repository\UtilisateurRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin')]
#[IsGranted('ROLE_ADMIN')]
class AdminController extends AbstractController
{
    #[Route('', name: 'admin_dashboard')]
    public function dashboard(OeuvreRepository $oeuvres, UtilisateurRepository $users): Response
    {
        return $this->render('admin/dashboard.html.twig', [
            'oeuvreCount' => count($oeuvres->findAll()),
            'userCount' => count($users->findAll()),
        ]);
    }

    #[Route('/utilisateurs', name: 'admin_utilisateur_index')]
    public function users(UtilisateurRepository $users): Response
    {
        return $this->render('admin/utilisateur/index.html.twig', ['users' => $users->findAll()]);
    }
}
