<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Partenaire;

class PartenaireController extends AbstractController
{
    #[Route('/partenaires', name: 'app_partenaire_index')]
    public function index(): Response
    {
        $partenaires = [];
        return $this->render('partenaire/index.html.twig', [
            'partenaires' => $partenaires,
        ]);
    }

    #[Route('/partenaires/proposer', name: 'app_partenaire_proposer')]
    public function proposer(Request $request, MailerInterface $mailer): Response
    {
        $projet = $request->query->get('projet', '');
        $success = false;
        if ($request->isMethod('POST')) {
            $nom = $request->request->get('nom');
            $organisation = $request->request->get('organisation');
            $email = $request->request->get('email');
            $projetForm = $request->request->get('projet');
            $message = $request->request->get('message');

            $adminEmail = 'diawarakha19@gmail.com'; // Adresse admin personnalisée
            $mail = (new Email())
                ->from($email)
                ->to($adminEmail)
                ->subject('Nouvelle proposition de partenariat')
                ->html('<h2>Nouvelle proposition de partenariat</h2>' .
                    '<p><strong>Nom :</strong> ' . htmlspecialchars($nom) . '</p>' .
                    '<p><strong>Organisation :</strong> ' . htmlspecialchars($organisation) . '</p>' .
                    '<p><strong>Email :</strong> ' . htmlspecialchars($email) . '</p>' .
                    '<p><strong>Projet concerné :</strong> ' . htmlspecialchars($projetForm) . '</p>' .
                    '<p><strong>Message :</strong><br>' . nl2br(htmlspecialchars($message)) . '</p>'
                );
            $mailer->send($mail);

            $this->addFlash('success', 'Votre proposition de partenariat a bien été envoyée. Merci !');
            $success = true;
        }
        return $this->render('partenaire/proposer.html.twig', [
            'projet' => $projet,
            'success' => $success
        ]);
    }

    #[Route('/admin/partenaires', name: 'admin_partenaire_index')]
    public function adminIndex(EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        $partenaires = $em->getRepository(Partenaire::class)->findAll();
        return $this->render('partenaire/admin_index.html.twig', [
            'partenaires' => $partenaires,
        ]);
    }

    #[Route('/admin/partenaires/ajouter', name: 'admin_partenaire_ajouter', methods: ['GET', 'POST'])]
    public function ajouter(Request $request, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        $partenaire = new Partenaire();
        if ($request->isMethod('POST')) {
            $partenaire->setNom($request->request->get('nom'));
            $partenaire->setLogo($request->request->get('logo', 'default.png'));
            $partenaire->setStatut($request->request->get('statut', 'en_attente'));
            $em->persist($partenaire);
            $em->flush();
            $this->addFlash('success', 'Partenaire ajouté.');
            return $this->redirectToRoute('admin_partenaire_index');
        }
        return $this->render('partenaire/admin_form.html.twig', [
            'partenaire' => $partenaire,
            'is_edit' => false
        ]);
    }

    #[Route('/admin/partenaires/{id}/modifier', name: 'admin_partenaire_modifier', methods: ['GET', 'POST'])]
    public function modifier(int $id, Request $request, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        $partenaire = $em->getRepository(Partenaire::class)->find($id);
        if (!$partenaire) {
            throw $this->createNotFoundException('Partenaire non trouvé');
        }
        if ($request->isMethod('POST')) {
            $partenaire->setNom($request->request->get('nom'));
            $partenaire->setLogo($request->request->get('logo', $partenaire->getLogo()));
            $partenaire->setStatut($request->request->get('statut', $partenaire->getStatut()));
            $em->flush();
            $this->addFlash('success', 'Partenaire modifié.');
            return $this->redirectToRoute('admin_partenaire_index');
        }
        return $this->render('partenaire/admin_form.html.twig', [
            'partenaire' => $partenaire,
            'is_edit' => true
        ]);
    }

    #[Route('/admin/partenaires/{id}/valider', name: 'admin_partenaire_valider', methods: ['POST'])]
    public function valider(int $id, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        $partenaire = $em->getRepository(Partenaire::class)->find($id);
        if ($partenaire) {
            $partenaire->setStatut('valide');
            $em->flush();
            $this->addFlash('success', 'Partenaire validé.');
        }
        return $this->redirectToRoute('admin_partenaire_index');
    }

    #[Route('/admin/partenaires/{id}/refuser', name: 'admin_partenaire_refuser', methods: ['POST'])]
    public function refuser(int $id, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        $partenaire = $em->getRepository(Partenaire::class)->find($id);
        if ($partenaire) {
            $partenaire->setStatut('refuse');
            $em->flush();
            $this->addFlash('success', 'Partenaire refusé.');
        }
        return $this->redirectToRoute('admin_partenaire_index');
    }

    #[Route('/admin/partenaires/{id}/supprimer', name: 'admin_partenaire_supprimer', methods: ['POST'])]
    public function supprimer(int $id, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        $partenaire = $em->getRepository(Partenaire::class)->find($id);
        if ($partenaire) {
            $em->remove($partenaire);
            $em->flush();
            $this->addFlash('success', 'Partenaire supprimé.');
        }
        return $this->redirectToRoute('admin_partenaire_index');
    }
} 