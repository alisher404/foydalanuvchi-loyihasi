<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class UserCreateAction extends AbstractController
{
    public function __invoke(User $user): void
    {
        print $user->getSurname() . PHP_EOL;
        print $user->getFullname() . PHP_EOL;
        print $user->getAge();
        exit();
    }

}
