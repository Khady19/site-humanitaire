<?php

namespace App\Controller;

use App\Entity\Transaction;
use App\Form\TransactionStateType;
use App\Repository\TransactionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\HttpFoundation\Request;

class TransactionController extends AbstractController
{
    #[Route('/transaction', name: 'app_transaction_index', methods: ['GET'])]
    #[IsGranted('ROLE_ADMIN')]
    public function index(TransactionRepository $transactionRepository): Response
    {
        return $this->render('transaction/index.html.twig', [
            'transactions' => $transactionRepository->findAll(),
        ]);
    }

    #[Route('/transaction/{id}/state', name: 'app_transaction_state', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function updateState(Transaction $transaction, Request $request, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(TransactionStateType::class, $transaction);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'L\'état de la transaction a été mis à jour avec succès.');
            
            return $this->redirectToRoute('app_don_index');
        }

        return $this->render('transaction/state.html.twig', [
            'transaction' => $transaction,
            'form' => $form->createView(),
        ]);
    }
}
