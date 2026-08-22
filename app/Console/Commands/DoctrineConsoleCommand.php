<?php

namespace App\Console\Commands;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\Console\ConsoleRunner;
use Doctrine\ORM\Tools\Console\EntityManagerProvider\SingleManagerProvider;
use Illuminate\Console\Command;
use Symfony\Component\Console\Application as SymfonyApplication;
use Symfony\Component\Console\Input\ArgvInput;

class DoctrineConsoleCommand extends Command
{
    protected $signature = 'doctrine {args?*}';

    protected $description = 'CLI nativa de Doctrine 3.';

    public function handle(EntityManagerInterface $entityManager): int
    {
        $cli = new SymfonyApplication('Doctrine CLI');
        $cli->setCatchExceptions(true);
        $cli->setAutoExit(false);

        $managerProvider = new SingleManagerProvider($entityManager);
        ConsoleRunner::addCommands($cli, $managerProvider);

        $args = $_SERVER['argv'];
        array_shift($args);
        array_shift($args);
        array_unshift($args, 'doctrine');

        return $cli->run(new ArgvInput($args));
    }
}
