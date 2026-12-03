<?php

namespace App\Controller\Admin;

use App\Entity\Oeuvre;
use App\Form\OeuvreFormType;
use App\Repository\OeuvreRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/oeuvres')]
#[IsGranted('ROLE_ADMIN')]
class OeuvreAdminController extends AbstractController
{
    #[Route('', name: 'admin_oeuvre_index')]
    public function index(OeuvreRepository $repo): Response
    {
        return $this->render('admin/oeuvre/index.html.twig', ['oeuvres' => $repo->findBy([], ['date_publication' => 'DESC'])]);
    }

    #[Route('/nouvelle', name: 'admin_oeuvre_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $oeuvre = new Oeuvre();
        $oeuvre->setExiste(true);
        $form = $this->createForm(OeuvreFormType::class, $oeuvre);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            if (!$oeuvre->getPhoto()) {
                $oeuvre->setPhoto('placeholder.svg');
            }
            $error = $this->handleUpload($request, $oeuvre);
            if ($error) {
                $this->addFlash('error', $error);
            } else {
                $em->persist($oeuvre); $em->flush();
                $this->addFlash('success', 'Œuvre créée.');
                return $this->redirectToRoute('admin_oeuvre_index');
            }
        }
        return $this->render('admin/oeuvre/form.html.twig', ['form' => $form, 'oeuvre' => $oeuvre]);
    }

    #[Route('/{id}/modifier', name: 'admin_oeuvre_edit')]
    public function edit(Oeuvre $oeuvre, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(OeuvreFormType::class, $oeuvre);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $error = $this->handleUpload($request, $oeuvre);
            if ($error) {
                $this->addFlash('error', $error);
            } else {
                $em->flush();
                $this->addFlash('success', 'Œuvre mise à jour.');
                return $this->redirectToRoute('admin_oeuvre_index');
            }
        }
        return $this->render('admin/oeuvre/form.html.twig', ['form' => $form, 'oeuvre' => $oeuvre]);
    }

    #[Route('/{id}/supprimer', name: 'admin_oeuvre_delete', methods: ['POST'])]
    public function delete(Oeuvre $oeuvre, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete-oeuvre-'.$oeuvre->getId(), (string) $request->request->get('_token'))) {
            $em->remove($oeuvre); $em->flush();
            $this->addFlash('success', 'Œuvre supprimée.');
        }
        return $this->redirectToRoute('admin_oeuvre_index');
    }

    private function handleUpload(Request $request, Oeuvre $oeuvre): ?string
    {
        /** @var UploadedFile|null $file */
        $file = $request->files->get('photo');
        if (!$file) return null;
        if ($file->getSize() > 5 * 1024 * 1024) return 'La photo ne doit pas dépasser 5 Mo.';
        if (!in_array($file->getMimeType(), ['image/jpeg', 'image/png', 'image/webp'], true)) return 'Format accepté : JPG, PNG ou WebP.';
        $name = bin2hex(random_bytes(8)).'.'.$file->guessExtension();
        $file->move($this->getParameter('kernel.project_dir').'/public/uploads/oeuvres', $name);
        $oeuvre->setPhoto($name);
        return null;
    }
}
