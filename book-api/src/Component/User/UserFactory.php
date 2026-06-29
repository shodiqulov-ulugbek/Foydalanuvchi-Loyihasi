<?php

declare(strict_types=1);

namespace App\Component\User;

use App\Entity\User;
use Symfony\Component\Clock\Datepoint;

class UserFactory
 {
   public function create
   (
    string $fullname,
    string $surname,
     int   $age

   ): User
      {
           $user = new User();

           $user->setFullname($fullname);
           $user->setSurname($surname);
           $user->setAge($age);

           return $user;

      }

 }
