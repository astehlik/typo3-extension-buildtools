<?php

declare(strict_types=1);

namespace De\SWebhosting\Buildtools\Command;

use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

final class CheckPhpStanCommand extends AbstractT3Command
{
    protected function configure(): void
    {
        $this->setName('t3:check:php:stan')
            ->setDescription('Runs static analysis using PHPStan.');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        // Mirrors t3_run_tests.sh: phpstan.ci.neon when the "CI" env var is "true" (set by
        // GitHub Actions and other CI systems), phpstan.local.neon otherwise.
        $configFile = getenv('CI') === 'true' ? 'phpstan.ci.neon' : 'phpstan.local.neon';
        $configPath = 'Build/phpstan/' . $configFile;

        if (!is_file($configPath)) {
            $output->writeln('<error>No ' . $configPath . ' found.</error>');

            return self::INVALID;
        }

        return $this->runProcess(
            [$this->binPath('phpstan'), 'analyse', '-c', $configPath],
            $output,
            ['XDEBUG_MODE' => 'off'],
        );
    }
}
