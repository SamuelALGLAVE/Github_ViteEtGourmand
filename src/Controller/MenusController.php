<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MenusController extends AbstractController
{
#[Route('/menus',name:'menus',schemes: [ 'https'])]
public function login(): Response {
    //return new Response('Hello World!');
    return $this->render( 'menus/menus.html.twig');
}
}
