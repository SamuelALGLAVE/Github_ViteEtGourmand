<?php

namespace App\Controller;

use App\Entity\Menu\Menu;
use App\Repository\MenuRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MenusController extends AbstractController
{
    #[Route('/menus', name: 'menus', schemes: ['https'])]
    public function menus(MenuRepository $menuRep): Response
    {
        //return new Response('Hello World!');
        return $this->render('menus/menus.html.twig', [
            'menus' => $menuRep->findAll(),
        ]);
    }

    #[Route('/MenuOrder', name: 'menuOrder', schemes: ['https'])]
    public function menuOrder(): Response
    {
        //return new Response('Hello World!');
        return $this->render('menus/orderMenu.html.twig');
    }

    #[Route('/MenuOrder/{id}', name: 'menuOrderId', schemes: ['https'])]
    public function menuOrderId(Menu $menu): Response
    {
        //return new Response('Hello World!');
        return $this->render('menus/orderMenuId.html.twig', [
            'menu' => $menu,
        ]);
    }

}
