<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Response;

#[Route('/test')]
class TestEmailController extends AbstractController
{
    #[Route('/email', name: 'test_email')]
    public function testEmail(MailerInterface $mailer): Response
    {
        $email = (new Email())
            ->from('noreply@maliahumanitaire.org')
            ->to('diawarakha19@gmail.com')
            ->subject('Test d\'envoi d\'email')
            ->text('Ceci est un test d\'envoi d\'email depuis Symfony.');

        $mailer->send($email);

        return new Response('Email envoyé avec succès !');
    }
}
