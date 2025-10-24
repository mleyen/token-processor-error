<?php

namespace App\Command;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:user:create',
    description: 'Create a user',
)]
class InitUserCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $em,
        private UserPasswordHasherInterface $hasher,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addOption('email', 'm', InputOption::VALUE_REQUIRED, 'E-mail')
            ->addOption('password', 'p', InputOption::VALUE_REQUIRED, 'Password')
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io      = new SymfonyStyle($input, $output);
        $options = $input->getOptions();

        // Check that the user does not exist
        $user = $this
            ->em
            ->getRepository(User::class)
            ->findOneByEmail($options['email'])
        ;
        if ($user instanceof User) {
            $io->warning("The user {$options['email']} already exists");

            return Command::INVALID;
        }

        $user = new User();
        $user->setEmail($options['email']);
        $hashed = $this->hasher->hashPassword($user, $options['password']);
        $user->setPassword($hashed);

        $this->em->persist($user);
        $this->em->flush();

        $io->success(sprintf(
            'User %s (%s) created successfully.',
            $user->getEmail(),
            $user->getId()
        ));

        return Command::SUCCESS;
    }
}
