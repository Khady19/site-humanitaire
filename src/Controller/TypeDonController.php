<?php

namespace App\Controller;

use App\Entity\TypeDon;
use App\Repository\TypeDonRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;
use App\Form\TypeDonFormType;

#[Route('/admin/types-dons')]
class TypeDonController extends AbstractController
{
    #[Route('/', name: 'admin_type_don_index')]
    public function index(TypeDonRepository $typeDonRepository)
    {
        $types = $typeDonRepository->findAllTypes();
        return $this->render('type_don/index.html.twig', [
            'types' => $types,
        ]);
    }

    #[Route('/init', name: 'admin_type_don_init')]
    public function initializeTypes(EntityManagerInterface $entityManager)
    {
        $types = [
            'Financier',
            'Matériel',
            'Nourriture',
            'Vêtements',
            'Scolaire',
            'Médical',
        ];

        foreach ($types as $libelle) {
            $typeDon = new TypeDon();
            $typeDon->setLibelle($libelle);
            $entityManager->persist($typeDon);
        }

        $entityManager->flush();

        return $this->redirectToRoute('admin_type_don_index');
    }

    #[Route('/new', name: 'admin_type_don_new')]
    public function new(Request $request, EntityManagerInterface $entityManager)
    {
        $typeDon = new TypeDon();
        $form = $this->createForm(TypeDonFormType::class, $typeDon);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($typeDon);
            $entityManager->flush();

            $this->addFlash('success', 'Type de don ajouté avec succès');
            return $this->redirectToRoute('admin_type_don_index');
        }

        return $this->render('type_don/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}/edit', name: 'admin_type_don_edit')]
    public function edit(Request $request, TypeDon $typeDon, EntityManagerInterface $entityManager)
    {
        $form = $this->createForm(TypeDonFormType::class, $typeDon);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Type de don modifié avec succès');
            return $this->redirectToRoute('admin_type_don_index');
        }

        return $this->render('type_don/edit.html.twig', [
            'type' => $typeDon,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/delete', name: 'admin_type_don_delete', methods: ['POST'])]
    public function delete(Request $request, TypeDon $typeDon, EntityManagerInterface $entityManager)
    {
        if ($this->isCsrfTokenValid('delete'.$typeDon->getId(), $request->request->get('_token'))) {
            $entityManager->remove($typeDon);
            $entityManager->flush();

            $this->addFlash('success', 'Type de don supprimé avec succès');
        }

        return $this->redirectToRoute('admin_type_don_index');
    }
}
