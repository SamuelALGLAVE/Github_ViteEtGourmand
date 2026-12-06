<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;

use Symfony\Component\Routing\Attribute\Route;

class LoginController extends AbstractController
{
    #[Route('/login',name:'login',schemes: [ 'https'])]
    public function login(): Response {
        //return new Response('Hello World!');
        return $this->render( 'login/login.html.twig');
    }


    #[Route('/signup',name:'login',schemes: [ 'https'])]
    public function signup(): Response {
        //return new Response('Hello World!');
        return $this->render( 'login/signup.html.twig');
    }
}
