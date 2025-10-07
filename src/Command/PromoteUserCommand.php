<?php

namespace App\Command;

use App\Entity\Utilisateur;
use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:user:promote',
    description: 'Promouvoir un utilisateur en lui donnant le rôle ADMIN',
)]
class PromoteUserCommand extends Command
{
    public function __construct(
        private UtilisateurRepository $utilisateurRepository,
        private EntityManagerInterface $entityManager
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('email', InputArgument::REQUIRED, 'Email de l\'utilisateur à promouvoir')
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $email = $input->getArgument('email');

        $utilisateur = $this->utilisateurRepository->findOneBy(['email' => $email]);

        if (!$utilisateur) {
            $io->error(sprintf('Aucun utilisateur trouvé avec l\'email: %s', $email));
            return Command::FAILURE;
        }

        if ($utilisateur->hasRole(Utilisateur::ROLE_ADMIN)) {
            $io->warning(sprintf('L\'utilisateur %s a déjà le rôle ADMIN', $email));
            return Command::SUCCESS;
        }

        $utilisateur->addRole(Utilisateur::ROLE_ADMIN);
        $this->entityManager->flush();

        $io->success(sprintf('L\'utilisateur %s (%s %s) a été promu ADMIN avec succès!', 
            $email, 
            $utilisateur->getPrenom(), 
            $utilisateur->getNom()
        ));

        return Command::SUCCESS;
    }
}
