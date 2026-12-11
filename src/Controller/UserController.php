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


    #[Route('/command-management',name:'command-management',schemes: [ 'https'])]
    public function commandManagement (): Response {
        //return new Response('Hello World!');
        return $this->render( 'users/employee-commands.html.twig');
    }

    #[Route('/menu-management',name:'menu-management',schemes: [ 'https'])]
    public function menuManagement (): Response {
        //return new Response('Hello World!');
        return $this->render( 'users/employee-menus.html.twig');
    }

    #[Route('/employee-management',name:'employee-management',schemes: [ 'https'])]
    public function employeeManagement (): Response {
        //return new Response('Hello World!');

        return $this->render( 'users/admin-employees.html.twig');
    }

    #[Route('/menu-data',name:'menu-data',schemes: [ 'https'])]
    public function menuData (): Response {
        //return new Response('Hello World!');

        return $this->render( 'users/menu-data.html.twig');
    }



}
