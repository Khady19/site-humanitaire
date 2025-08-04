<?php

namespace App\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Filesystem\Filesystem;

class CleanFilesCommand extends Command
{
    protected static $defaultName = 'app:clean:files';
    
    private $fs;
    private $projectDir;

    public function __construct(Filesystem $fs)
    {
        parent::__construct();
        $this->fs = $fs;
        $this->projectDir = __DIR__ . '/../../../';
    }

    protected function configure(): void
    {
        $this
            ->setDescription('Nettoie les fichiers de session obsolètes')
            ->setHelp('Cette commande nettoie les fichiers de session qui peuvent contenir des références obsolètes à ROLE_USER');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $sessionsDir = $this->projectDir . '/var/sessions/dev';
        
        if (file_exists($sessionsDir)) {
            $this->fs->remove($sessionsDir);
            $this->fs->mkdir($sessionsDir);
            $output->writeln('Sessions obsolètes nettoyées avec succès.');
        } else {
            $output->writeln('Aucune session à nettoyer.');
        }
        
        return Command::SUCCESS;
    }
}
