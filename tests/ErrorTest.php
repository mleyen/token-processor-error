<?php

namespace App\Tests;

use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class ErrorTest extends WebTestCase
{
    // For some reason, the error cannot be reproduced in PHPUnit
    public function testSomething(): void
    {
        $client   = static::createClient();
        $userRepo = static::getContainer()->get(UserRepository::class);
        $user     = $userRepo->findOneByEmail('user@example.com');
        $client->loginUser($user);

        dump($client->request('GET', '/'));
        dump($client->request('GET', '/test'));

        $this->assertResponseIsSuccessful();
    }
}
