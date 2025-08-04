<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\Routing\Annotation\Route;

class ImageController extends AbstractController
{
    #[Route('/assets/images/backgrounds/hero-background.jpg', name: 'hero_background_image')]
    public function heroBackgroundImage(): Response
    {
        $imagePath = $this->getParameter('kernel.project_dir') . '/public/assets/images/backgrounds/hero-background.jpg';
        
        if (!file_exists($imagePath)) {
            throw $this->createNotFoundException('Image not found');
        }

        $response = new Response();
        $response->headers->set('Content-Type', 'image/jpeg');
        $response->setContent(file_get_contents($imagePath));
        
        return $response;
    }
}
