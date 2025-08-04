<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Form\ContactFormType;
use Symfony\Component\HttpFoundation\Request;

class ContactController extends AbstractController
{
    #[Route('/contact', name: 'app_contact')]
    public function index(Request $request): Response
    {
        $form = $this->createForm(ContactFormType::class);
        return $this->render('contact/index.html.twig', [
            'adresse' => 'Bamako, Mali',
            'email' => 'contact@malia-humanitaire.org',
            'telephone' => '+223 99 99 99 99',
            'mapUrl' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d...',
            'form' => $form->createView(),
        ]);
    }
} 