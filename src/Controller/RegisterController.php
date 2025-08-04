<?php

namespace App\Controller;

use App\Entity\Users;
use App\Form\UserType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use DateTime;

class RegisterController extends AbstractController
{
   #[Route('/register', name: 'app_register')]
public function register(
    ManagerRegistry $doctrine,
    Request $request,
    UserPasswordHasherInterface $passwordHasher
): Response {
    $em = $doctrine->getManager();
    $user = new Users();
    $form = $this->createForm(UserType::class, $user);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        $user->setCreatedAt(new \DateTime());

        // 🔒 Hash password
        $hashedPassword = $passwordHasher->hashPassword($user, $user->getPassword());
        $user->setPassword($hashedPassword);
        $user->setRole('utilisateur');

        $em->persist($user);
        $em->flush();

        $this->addFlash('success', 'Inscription réussie !');
        return $this->redirectToRoute('app_login');
    }

    return $this->render('register/index.html.twig', [
        'form' => $form->createView(),
    ]);
}

}