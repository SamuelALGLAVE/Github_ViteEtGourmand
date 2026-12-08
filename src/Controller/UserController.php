<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class UserController extends AbstractController
{
    #[Route('/user',name:'user',schemes: [ 'https'])]
    public function menus(): Response {
        //return new Response('Hello World!');
        return $this->render( 'users/user.html.twig');
    }
}
