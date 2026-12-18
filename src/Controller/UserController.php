<?php

namespace App\Controller;
use App\Enum\TypeMet;
use App\Entity\Menu\Menu;
use App\Entity\Menu\Met;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class UserController extends AbstractController
{
    #[Route('/user', name: 'user', schemes: ['https'])]
    public function menus(): Response
    {
        //return new Response('Hello World!');
        return $this->render('users/user.html.twig');
    }


    #[Route('/command-management', name: 'command-management', schemes: ['https'])]
    public function commandManagement(): Response
    {
        //return new Response('Hello World!');
        return $this->render('users/employee-commands.html.twig');
    }

    #[Route('/menu-management', name: 'menu-management', schemes: ['https'])]
    public function menuManagement(): Response
    {
        //return new Response('Hello World!');
        return $this->render('users/employee-menus.html.twig');
    }

    #[Route('/menu-management/{id}', name: 'menu-management-Id', schemes: ['https'])]
    public function menuManagementId(Menu                   $menu,
                                     Request                $request,
                                     EntityManagerInterface $entityManager
    ): Response
    {

        if ($request->isMethod('POST')) {

            $titre = $request->request->get('titre');

            if (is_string($titre) && trim($titre) !== '') {
                $menu->setTitre(trim($titre));

                $entityManager->flush();
                return $this->redirectToRoute('menu-management-Id', [
                    'id' => $menu->getId(),
                ]);
            }
        }
        return $this->render('users/employee-menusId.html.twig', ['menu' => $menu,]);
    }

    #[Route('/menu-management/{id}/met/update', name: 'menu-management-met-update', methods: ['POST'], schemes: ['https'])]
    public function updateMet(
        Menu                   $menu,
        Request                $request,
        EntityManagerInterface $entityManager
    ): Response
    {
        $metId = $request->request->get('met_id');
        $nom = $request->request->get('nom');

        if (!is_string($nom) || trim($nom) === '') {
            return $this->json(['error' => 'Nom invalide'], Response::HTTP_BAD_REQUEST);
        }

        $met = $entityManager->getRepository(\App\Entity\Menu\Met::class)->find($metId);

        if (!$met || !$met->getMenus()->contains($menu)) {
            return $this->json(['error' => 'Met introuvable'], Response::HTTP_NOT_FOUND);
        }

        $met->setNom(trim($nom));
        $entityManager->flush();

        return $this->json([
            'status' => 'ok',
            'id' => $met->getId(),
            'nom' => $met->getNom(),
        ]);
    }

    #[Route('/menu-management/{id}/met/add', name: 'menu-management-met-add', methods: ['POST'], schemes: ['https'])]
    public function addMet(
        Menu                   $menu,
        Request                $request,
        EntityManagerInterface $entityManager
    ): Response
    {

        $nom = $request->request->get('nom');
        $type = $request->request->get('type');

        if (!is_string($nom) || trim($nom) === '') {
            return $this->json(['error' => 'Nom invalide'], Response::HTTP_BAD_REQUEST);
        }

        $met = new Met();
        $met->setNom(trim($nom));
        if (is_string($type) && $type !== '') {
            $enumType = TypeMet::tryFrom($type);
            if ($enumType !== null) {
                $met->setType($enumType);
            }
        }
        $menu->addMet($met);
        $entityManager->persist($met);
        $entityManager->flush();


        return $this->json([
            'status' => 'ok',
            'menu_id' => $menu->getId(),
            'met_id' => $met->getId(),
            'nom' => $met->getNom()
        ], Response::HTTP_CREATED);
    }


    #[Route('/employee-management', name: 'employee-management', schemes: ['https'])]
    public function employeeManagement(): Response
    {
        //return new Response('Hello World!');

        return $this->render('users/admin-employees.html.twig');
    }

    #[Route('/menu-data', name: 'menu-data', schemes: ['https'])]
    public function menuData(): Response
    {
        //return new Response('Hello World!');

        return $this->render('users/menu-data.html.twig');
    }


    #[Route('/menu-management/{id}/met/detach', name: 'menu-management-met-detach', methods: ['POST'], schemes: ['https'])]
    public function detachMetFromMenu(
        Menu                   $menu,
        Request                $request,
        EntityManagerInterface $entityManager
    ): Response {
        $metId = $request->request->get('met_id');
        $met = $metId ? $entityManager->getRepository(Met::class)->find($metId) : null;

        if (!$met) {
            return $this->json(['error' => 'Met introuvable'], Response::HTTP_NOT_FOUND);
        }

        $menu->removeMet($met);
        $entityManager->flush();

        return $this->json([
            'status' => 'ok',
            'menu_id' => $menu->getId(),
            'met_id' => $met->getId(),
        ]);
    }


    #[Route('/menu-management/{id}/met/delete', name: 'menu-management-met-delete', methods: ['POST'], schemes: ['https'])]
    public function deleteMet(
        Menu                   $menu,
        Request                $request,
        EntityManagerInterface $entityManager
    ): Response {
        $metId = $request->request->get('met_id');
        $met = $metId ? $entityManager->getRepository(Met::class)->find($metId) : null;

        if (!$met) {
            return $this->json(['error' => 'Met introuvable'], Response::HTTP_NOT_FOUND);
        }

// Détache le Met de tous les menus associés
        foreach ($met->getMenus() as $menu) {
            $menu->removeMet($met);
        }
        $entityManager->remove($met);
        $entityManager->flush();

        return $this->json([
            'status' => 'ok',
            'deleted_id' => $metId,
        ]);
    }


}
