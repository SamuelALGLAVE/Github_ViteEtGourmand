<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\User\Utilisateur;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\User\Role;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;


class LoginController extends AbstractController
{
    #[Route('/login',name:'login',schemes: [ 'https'])]
    public function login(AuthenticationUtils $authenticationUtils): Response {
        //return new Response('Hello World!');
        $error = $authenticationUtils->getLastAuthenticationError();
        $lastUsername = $authenticationUtils->getLastUserName();

        return $this->render( 'login/login.html.twig', [
            'last_username' => $lastUsername,
            'error' =>$error,
        ]);
    }


    #[Route('/logout', name: 'logout')]
    public function logout(): void
    {
        throw new \LogicException('Cette méthode est interceptée par le firewall Symfony.');
    }
    #[Route('/signup',name:'signup',schemes: [ 'https'])]
    public function signup(): Response {
        //return new Response('Hello World!');
        return $this->render( 'login/signup.html.twig');
    }


    #[Route('/signup/validation', name: 'signup-validation', methods: ['POST'], schemes: ['https'])]
    public function addUser(
        Request                $request,
        EntityManagerInterface $entityManager,
            UserPasswordHasherInterface $passwordHasher

    ): Response
    {

        $role=$entityManager->getRepository(Role::class)->find(1);
        $roles[] = $role;
        $nom = $request->request->get('nom');
        $prenom = $request->request->get('prenom');
        $telephone = $request->request->get('telephone');
        $email = $request->request->get('email');
        $adresse = $request->request->get('num-voie');
        $ville = $request->request->get('ville');
        $cp = $request->request->get('cp');
        $password=$request->request->get('password');

        $utilisateur = new Utilisateur();
        $utilisateur->setNom($nom);
        $utilisateur->setPrenom($prenom);
        $utilisateur->setTelephone($telephone);
        $utilisateur->setEmail($email);
        $utilisateur->setAdressePostale($adresse);
        $utilisateur->setVille($ville);
        $utilisateur->setCodePostal($cp);
        $utilisateur->setPassword(
            $passwordHasher->hashPassword($utilisateur, $password)
        );
        if ($role !== null) {
            $utilisateur->setRoles([$role->getLibelle()]);
        } else {
            $utilisateur->setRoles(['ROLE_USER']);
        }        //$utilisateur->setRole($role);
        $entityManager->persist($utilisateur);
        $entityManager->flush();


 return $this->redirectToRoute('signup');
    }



}
