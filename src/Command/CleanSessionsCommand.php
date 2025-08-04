<?php

namespace App\Command;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

class CleanSessionsCommand extends Command
{
    protected static $defaultName = 'app:clean:sessions';
    
    private $entityManager;
    private $tokenStorage;

    public function __construct(EntityManagerInterface $entityManager, TokenStorageInterface $tokenStorage)
    {
        parent::__construct();
        $this->entityManager = $entityManager;
        $this->tokenStorage = $tokenStorage;
    }

    protected function configure(): void
    {
        $this
            ->setDescription('Nettoie les sessions et les tokens obsolètes')
            ->setHelp('Cette commande nettoie les sessions et les tokens qui peuvent contenir des références obsolètes à ROLE_USER');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        // Supprime le token actuel
        $this->tokenStorage->setToken(null);
        
        // Supprime les sessions obsolètes
        $connection = $this->entityManager->getConnection();
        $connection->executeQuery('TRUNCATE TABLE sessions');
        
        $output->writeln('Sessions et tokens obsolètes nettoyés avec succès.');
        return Command::SUCCESS;
    }
}
