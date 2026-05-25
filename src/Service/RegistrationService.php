<?php

namespace App\Service;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class RegistrationService
{
    public function __construct(
        private EntityManagerInterface $em,
        private UserPasswordHasherInterface $hasheur
    ) {
    }

    public function register(User $nouvelUtilisateur, string $mdpEnClair): void
    {
        // on hash le mot de passe
        $mdpHache = $this->hasheur->hashPassword($nouvelUtilisateur, $mdpEnClair);
        
        $nouvelUtilisateur->setPassword($mdpHache);
        // on lui donne le role par defaut
        $nouvelUtilisateur->setRoles(['ROLE_USER']);

        $this->em->persist($nouvelUtilisateur);
        $this->em->flush();
    }
}
