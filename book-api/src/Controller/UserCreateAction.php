<?php

declare(strict_types=1);

namespace App\Controller;

use ApiPlatform\Symfony\Validator\Validator;
use ApiPlatform\Validator\ValidatorInterface;
use App\Component\User\UserFactory;
use App\Component\User\UserManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class UserCreateAction  extends AbstractController
{

public function __construct(
    private UserFactory $userFactory,
    private UserManager $userManager,
    private ValidatorInterface $validator
)
{

}
     public function __invoke(User $user): void
     {
         $this->validator->validate($user);

         $user = $this->userFactory->create(
             $user->getFullname(),
             $user->getSurname(),
             $user->getAge()
         );
         $this->userManager->save($user, true);

         print_r($user);
         exit();
     }
}
