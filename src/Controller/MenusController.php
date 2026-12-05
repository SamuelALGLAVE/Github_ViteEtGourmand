<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MenusController extends AbstractController
{
#[Route('/menus',name:'menus',schemes: [ 'https'])]
public function menus(): Response {
    //return new Response('Hello World!');
    return $this->render( 'menus/menus.html.twig');
}

#[Route('/MenuOrder',name:'menuOrder',schemes: [ 'https'])]
    public function menuOrder(): Response {
        //return new Response('Hello World!');
        return $this->render( 'menus/orderMenu.html.twig');
}


}
