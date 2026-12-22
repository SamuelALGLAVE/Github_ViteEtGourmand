<?php

namespace App\Controller;

use App\Entity\Menu\Allergene;
use App\Entity\Menu\Regime;
use App\Enum\TypeMet;
use App\Entity\Menu\Menu;
use App\Entity\Menu\Met;
use App\Repository\MetRepository;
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
    public function menuManagementId(
        Menu                   $menu,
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

        $tousLesMets = $entityManager->getRepository(Met::class)->findAll();
        $tousLesRegimes = $entityManager->getRepository(Regime::class)->findAll();
        $tousLesAllergenes = $entityManager->getRepository(Allergene::class)->findAll();
        $menuAllergenes = [];
        foreach ($menu->getMets() as $met) {
            foreach ($met->getAllergenes() as $allergene) {
                $menuAllergenes[$allergene->getId()] = $allergene;
            }
        }


        return $this->render('users/employee-menusId.html.twig', [
            'menu' => $menu,
            'tous_les_mets' => $tousLesMets,
            'tous_les_regimes' => $tousLesRegimes,
            "tous_les_allergenes" => $tousLesAllergenes,
            "allergenes_menu" => $menuAllergenes,
        ]);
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
        $nomTrimmed = is_string($nom) ? trim($nom) : '';
        $enumType = is_string($type) && $type !== '' ? TypeMet::tryFrom($type) : null;

        if ($nomTrimmed === '' || $enumType === null) {
            return $this->json([
                'error' => 'Nom ou type invalide.',
            ], Response::HTTP_BAD_REQUEST);
        }

        $existingMet = $entityManager->getRepository(Met::class)->findOneBy([
            'nom' => $nomTrimmed,
            'type' => $enumType,
        ]);

        if ($existingMet !== null) {
            return $this->json([
                'error' => sprintf('Un met "%s" existe déjà dans cette catégorie.', $nomTrimmed),
                'met_id' => $existingMet->getId(),
                'nom' => $existingMet->getNom(),
                'type' => $enumType->value,
            ], Response::HTTP_CONFLICT);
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
    ): Response
    {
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
        Request                $request,
        EntityManagerInterface $entityManager
    ): Response
    {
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

    #[Route('/menu-management/{id}/met/attach', name: 'menu-management-met-attach', methods: ['POST'], schemes: ['https'])]
    public function attachMet(
        Menu                   $menu,
        Request                $request,
        EntityManagerInterface $entityManager
    ): Response
    {

        $metId = $request->request->get('met_id');

        if (!$metId) {
            return $this->json(['error' => 'met_id manquant'], Response::HTTP_BAD_REQUEST);
        }

        $met = $entityManager->getRepository(Met::class)->find($metId);

        if (!$met) {
            return $this->json(['error' => 'Met introuvable'], Response::HTTP_NOT_FOUND);
        }

        if ($menu->getMets()->contains($met)) {
            return $this->json([
                'status' => 'already_exists',
                'message' => 'Ce met est déjà dans ce menu.',
                'met_id' => $met->getId(),
                'nom' => $met->getNom(),
            ], Response::HTTP_CONFLICT);
        }

        if (!$menu->getMets()->contains($met)) {
            $menu->addMet($met);
            $entityManager->flush();
        }

        return $this->json([
            'status' => 'ok',
            'menu_id' => $menu->getId(),
            'met_id' => $met->getId(),
            'nom' => $met->getNom(),
        ]);
    }

    #[Route('/menu-management/{id}/description', name: 'menu-management-description-update', methods: ['POST'], schemes: ['https'])]
    public function updateDescription(
        Menu                   $menu,
        Request                $request,
        EntityManagerInterface $entityManager
    ): Response
    {

        $description = $request->request->get('menu_description') ?? $request->request->get('description');
        if (!is_string($description) || trim($description) === '') {
            return $this->json(['error' => 'Description invalide'], Response::HTTP_BAD_REQUEST);
        }


        $menu->setDescription(trim($description));
        $entityManager->flush();

        return $this->json([
            'status' => 'ok',
            'description' => $menu->getDescription(),
        ]);
    }

    #[Route('/menu-management/{id}/regime/add', name: 'menu-management-regime-add', methods: ['POST'], schemes: ['https'])]
    public function addRegime(
        Menu                   $menu,
        Request                $request,
        EntityManagerInterface $entityManager
    ): Response
    {

        $libelle = $request->request->get('libelle');
        $libelleTrimmed = is_string($libelle) ? trim($libelle) : '';

        if ($libelleTrimmed === '') {
            return $this->json([
                'error' => 'Nom invalide.',
            ], Response::HTTP_BAD_REQUEST);
        }

        $existingRegime = $entityManager->getRepository(Regime::class)->findOneBy([
            'libelle' => $libelleTrimmed,
        ]);

        if ($existingRegime !== null) {
            return $this->json([
                'error' => sprintf('Un met "%s" existe déjà dans cette catégorie.', $libelleTrimmed),
                'met_id' => $existingRegime->getId(),
                'nom' => $existingRegime->getLibelle(),
            ], Response::HTTP_CONFLICT);
        }

        $regime = new Regime();
        $regime->setLibelle(trim($libelleTrimmed));

        $menu->addRegime($regime);
        $entityManager->persist($regime);
        $entityManager->flush();


        return $this->json([
            'status' => 'ok',
            'menu_id' => $menu->getId(),
            'regime_id' => $regime->getId(),
            'nom' => $regime->getLibelle()
        ], Response::HTTP_CREATED);
    }

    #[Route('/menu-management/{id}/regime/attach', name: 'menu-management-regime-attach', methods: ['POST'], schemes: ['https'])]
    public function attachRegime(
        Menu                   $menu,
        Request                $request,
        EntityManagerInterface $entityManager
    ): Response
    {

        $regimeId = $request->request->get('regime_id');

        if (!$regimeId) {
            return $this->json(['error' => 'regime_id manquant'], Response::HTTP_BAD_REQUEST);
        }

        $regime = $entityManager->getRepository(Regime::class)->find($regimeId);
        if (!$regime) {
            return $this->json(['error' => 'Régime introuvable'], Response::HTTP_NOT_FOUND);
        }
        if ($menu->getRegimes()->contains($regime)) {
            return $this->json([
                'status' => 'already_exists',
                'message' => 'Ce met est déjà dans ce menu.',
                'regime_id' => $regime->getId(),
                'libelle' => $regime->getLibelle(),
            ], Response::HTTP_CONFLICT);
        }


        if (!$menu->getRegimes()->contains($regime)) {
            $menu->addRegime($regime);
            $entityManager->flush();
        }

        return $this->json([
            'status' => 'ok',
            'menu_id' => $menu->getId(),
            'regime_id' => $regime->getId(),
            'libelle' => $regime->getLibelle(),
        ]);
    }

    #[Route('/menu-management/{id}/regime/detach', name: 'menu-management-regime-detach', methods: ['POST'], schemes: ['https'])]
    public function detachRegimeFromMenu(
        Menu                   $menu,
        Request                $request,
        EntityManagerInterface $entityManager
    ): Response
    {
        $regimeId = $request->request->get('regime_id');
        $regime = $regimeId ? $entityManager->getRepository(Regime::class)->find($regimeId) : null;

        if (!$regime) {
            return $this->json(['error' => 'Régime introuvable'], Response::HTTP_NOT_FOUND);
        }

        $menu->removeRegime($regime);
        $entityManager->flush();

        return $this->json([
            'status' => 'ok',
            'menu_id' => $menu->getId(),
            'met_id' => $regime->getId(),
        ]);
    }


    #[Route('/menu-management/{id}/regime/delete', name: 'menu-management-regime-delete', methods: ['POST'], schemes: ['https'])]
    public function deleteRegime(
        Request                $request,
        EntityManagerInterface $entityManager
    ): Response
    {
        $regimeId = $request->request->get('regime_id');
        $regime = $regimeId ? $entityManager->getRepository(Regime::class)->find($regimeId) : null;

        if (!$regime) {
            return $this->json(['error' => 'Régime introuvable'], Response::HTTP_NOT_FOUND);
        }

// Détache le Met de tous les menus associés
        foreach ($regime->getMenus() as $menu) {
            $menu->removeRegime($regime);
        }
        $entityManager->remove($regime);
        $entityManager->flush();

        return $this->json([
            'status' => 'ok',
            'deleted_id' => $regimeId,
        ]);
    }

    #[Route('/menu-management/{id}/met/update', name: 'menu-management-met-update', methods: ['POST'], schemes: ['https'])]
    public function updateRegime(
        Menu                   $menu,
        Request                $request,
        EntityManagerInterface $entityManager
    ): Response
    {
        $regimeId = $request->request->get('allergene_id');
        $libelle = $request->request->get('libelle');

        if (!is_string($libelle) || trim($libelle) === '') {
            return $this->json(['error' => 'Nom invalide'], Response::HTTP_BAD_REQUEST);
        }

        $regime = $entityManager->getRepository(\App\Entity\Menu\Allergene::class)->find($regimeId);

        if (!$regime || !$regime->getMenus()->contains($menu)) {
            return $this->json(['error' => 'Allergène introuvable'], Response::HTTP_NOT_FOUND);
        }

        $regime->setLibelle(trim($libelle));
        $entityManager->flush();

        return $this->json([
            'status' => 'ok',
            'id' => $regime->getId(),
            'nom' => $regime->getLibelle(),
        ]);
    }

    #[Route('/menu-management/{id}/allergene/add', name: 'menu-management-allergene-add', methods: ['POST'], schemes: ['https'])]
    public function addAllergene(
        Menu                   $menu,
        Request                $request,
        MetRepository          $metRepository,
        EntityManagerInterface $entityManager
    ): Response
    {

        $libelle = $request->request->get('libelle');
        $libelleTrimmed = is_string($libelle) ? trim($libelle) : '';
        $metId = $request->request->get('met_id');
        $met = $metRepository->find($metId);
        if (!$met) {
            return $this->json([
                'error' => 'Met introuvable.'
            ], Response::HTTP_BAD_REQUEST);
        }
        if ($libelleTrimmed === '') {
            return $this->json([
                'error' => 'Nom invalide.',
            ], Response::HTTP_BAD_REQUEST);
        }

        $existingAllergene = $entityManager->getRepository(Allergene::class)->findOneBy([
            'libelle' => $libelleTrimmed,
        ]);

        if ($existingAllergene !== null) {
            return $this->json([
                'error' => sprintf('Un allergène "%s" existe déjà dans cette catégorie.', $libelleTrimmed),
                'allergene_id' => $existingAllergene->getId(),
                'nom' => $existingAllergene->getLibelle(),
            ], Response::HTTP_CONFLICT);
        }

        $allergene = new Allergene();
        $allergene->setLibelle(trim($libelleTrimmed));

        $met->addAllergene($allergene);
        $entityManager->persist($allergene);
        $entityManager->flush();


        return $this->json([
            'status' => 'ok',
            'menu_id' => $menu->getId(),
            'allergene_id' => $allergene->getId(),
            'libelle' => $allergene->getLibelle()
        ], Response::HTTP_CREATED);
    }

    #[Route('/menu-management/{id}/allergene/attach', name: 'menu-management-allergene-attach', methods: ['POST'], schemes: ['https'])]
    public function attachAllergene(
        Menu                   $menu,
        Request                $request,
        MetRepository          $metRepository,

        EntityManagerInterface $entityManager
    ): Response
    {

        $metId = $request->request->get('met_id');
        $met = $metRepository->find($metId);
        $allergeneId = $request->request->get('allergene_id');

        if (!$allergeneId) {
            return $this->json(['error' => 'allergene_id manquant'], Response::HTTP_BAD_REQUEST);
        }

        $allergene = $entityManager->getRepository(Allergene::class)->find($allergeneId);
        if (!$allergene) {
            return $this->json(['error' => 'Allergène introuvable'], Response::HTTP_NOT_FOUND);
        }

        if ($menu->getAllergenes()->contains($allergene)) {
            return $this->json([
                'status' => 'already_exists',
                'message' => 'Cet allergène est déjà dans ce menu.',
                'allergene_id' => $allergene->getId(),
                'libelle' => $allergene->getLibelle(),
            ], Response::HTTP_CONFLICT);
        }


        if (!$met->getAllergenes()->contains($allergene)) {
            $met->addAllergene($allergene);
            $entityManager->flush();
        }

        return $this->json([
            'status' => 'ok',
            'menu_id' => $menu->getId(),
            'regime_id' => $allergene->getId(),
            'libelle' => $allergene->getLibelle(),
        ]);
    }


    #[Route('/menu-management/{id}/allergene/update', name: 'menu-management-allergene-update', methods: ['POST'], schemes: ['https'])]
    public function updateAllergene(
        Menu                   $menu,
        Request                $request,
        EntityManagerInterface $entityManager
    ): Response
    {
        $allergeneId = $request->request->get('allergene_id');
        $libelle = $request->request->get('libelle');

        if (!is_string($libelle) || trim($libelle) === '') {
            return $this->json(['error' => 'Nom invalide'], Response::HTTP_BAD_REQUEST);
        }

        $allergene = $entityManager->getRepository(\App\Entity\Menu\Allergene::class)->find($allergeneId);

        if (!$allergene ) {
            return $this->json(['error' => 'Allergène introuvable'], Response::HTTP_NOT_FOUND);
        }

        $allergene->setLibelle(trim($libelle));
        $entityManager->flush();

        return $this->json([
            'status' => 'ok',
            'allergene_id' => $allergene->getId(),
            'libellé' => $allergene->getLibelle(),
        ]);
    }

    #[Route('/menu-management/{id}/allergene/detach', name: 'menu-management-allergene-detach', methods: ['POST'], schemes: ['https'])]
    public function detachAllergene(
        Menu                   $menu,
        Request                $request,
        MetRepository          $metRepository,
        EntityManagerInterface $entityManager
    ): Response
    {


        $metId = $request->request->get('met_id');
        $met = $metRepository->find($metId);
        $allergeneId = $request->request->get('allergene_id');
        $allergene = $entityManager->getRepository(Allergene::class)->find($allergeneId);

        if (!$allergene) {
            return $this->json(['error' => 'Allergène introuvable'], Response::HTTP_NOT_FOUND);
        }

        $met->removeAllergene($allergene);
        $entityManager->flush();

        return $this->json([
            'status' => 'ok',
            'menu_id' => $menu->getId(),
            'met_id' => $met->getId(),
            'allergene_id' => $allergene->getId(),
        ]);
    }




    #[Route('/menu-management/{id}/allergene/delete', name: 'menu-management-allergene-delete', methods: ['POST'], schemes: ['https'])]
    public function deleteAllergene(
        Request                $request,
        EntityManagerInterface $entityManager
    ): Response
    {
        $allergeneId = $request->request->get('allergene_id');
        $allergene = $allergeneId ? $entityManager->getRepository(Allergene::class)->find($allergeneId) : null;

        if (!$allergene) {
            return $this->json(['error' => 'Allergène introuvable'], Response::HTTP_NOT_FOUND);
        }
        foreach ($allergene->getMets() as $met) {
            $met->removeAllergene($allergene);
        }
        $entityManager->remove($allergene);
        $entityManager->flush();

        return $this->json([
            'status' => 'ok',
            'deleted_id' => $allergeneId,
        ]);
    }

    #[Route('/menu-management/{id}/stock', name: 'menu-management-stock-update', methods: ['POST'], schemes: ['https'])]
    public function updateStock(
        Menu                   $menu,
        Request                $request,
        EntityManagerInterface $entityManager
    ): Response
    {

        $stock = $request->request->get('menu_stock') ?? $request->request->get('stock');
        if (!is_string($stock) || !ctype_digit(trim($stock))) {
            return $this->json([
                'error' => 'Stock invalide'
            ], Response::HTTP_BAD_REQUEST);
        }


        $menu->setQuantiteRestante((int) trim($stock));
        $entityManager->flush();

        return $this->json([
            'status' => 'ok',
            'description' => $menu->getDescription(),
        ]);
    }


}
