<?php

namespace App\Command;

use App\Entity\Menu\Allergene;
use App\Entity\Menu\Menu;
use App\Entity\Menu\Met;
use App\Entity\Menu\Regime;
use App\Entity\Menu\Theme;
use App\Enum\TypeMet;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'app:seed-menus', description: 'Insère les 3 menus de base en base de données')]
class SeedMenusCommand extends Command
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
    )
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int


    {
        $allergenes = [];
        $allergenesData = ['Aucun'];
        foreach ($allergenesData as $libelle) {
            $allergene = new Allergene();
            $allergene->setLibelle($libelle);

            $this->entityManager->persist($allergene);

            $allergenes[] = $allergene;
        }
        $mets = [];
        $metsData = [
            ['nom' => 'Beignets de légumes', 'type' => TypeMet::ENTREE, "allergenes" => [$allergenes[0]]],
            ['nom' => 'Mini salade César', 'type' => TypeMet::ENTREE, "allergenes" => [$allergenes[0]], 'nomPhoto' => 'Salade_Cesar.png'],
            ['nom' => 'Légumes crus rapés de saison', 'type' => TypeMet::ENTREE, "allergenes" => [$allergenes[0]]],
            ['nom' => 'Poulet avec pommes de terre et haricots verts', 'type' => TypeMet::PLAT, "allergenes" => [$allergenes[0]], 'nomPhoto' => 'Poulet_haricots_pdt.png'],
            ['nom' => 'Poisson avec frites et légumes de saison', 'type' => TypeMet::PLAT, "allergenes" => [$allergenes[0]]],
            ['nom' => 'Oeufs au plat avec choux de Bruxelles', 'type' => TypeMet::PLAT, "allergenes" => [$allergenes[0]]],
            ['nom' => 'Moelleux au chocolat', 'type' => TypeMet::DESSERT, "allergenes" => [$allergenes[0]], 'nomPhoto' => 'Moelleux_chocolat.png'],
            ['nom' => 'Coupe de fruits', 'type' => TypeMet::DESSERT, "allergenes" => [$allergenes[0]]],
            ['nom'=> 'Beignets de truffes et légumes',  'type' => TypeMet::ENTREE, "allergenes" => [$allergenes[0]] , 'nomPhoto' => 'Beignets_de_legumes.png'],
            ['nom' => 'mini salade aux noix', 'type' => TypeMet::ENTREE, "allergenes" => [$allergenes[0]]],
            ['nom' => 'Dinde avec pommes dauphines sautées et épinards', 'type' => TypeMet::PLAT, "allergenes" => [$allergenes[0]], 'nomPhoto' => 'Dinde_pommes_dauphines.png'],
            ['nom' => 'Maquereau sélectionné avec frites et coulis de tomate', 'type' => TypeMet::PLAT, "allergenes" => [$allergenes[0]]],
            ['nom' => 'Steak Vegan avec Brocolis et frites de patates douces', 'type' => TypeMet::PLAT, "allergenes" => [$allergenes[0]]],
            ['nom' => 'Moelleux au chocolat et framboises', 'type' => TypeMet::DESSERT, "allergenes" => [$allergenes[0]]],
            ['nom' => 'Coupe de fruit d\'hiver', 'type' => TypeMet::DESSERT, "allergenes" => [$allergenes[0]], 'nomPhoto' => 'Coupe_fruit_hiver.png'],
            ['nom' => 'Gaspacho', 'type' => TypeMet::ENTREE, "allergenes" => [$allergenes[0]], 'nomPhoto' => 'Gaspacho.png'],
            ['nom' => 'Légumes crus rapés d\'été', 'type' => TypeMet::ENTREE, "allergenes" => [$allergenes[0]]],
            ['nom' => 'jambon avec pommes de terre et haricots verts', 'type' => TypeMet::PLAT, "allergenes" => [$allergenes[0]]],
            ['nom' => 'Saumon cru sélectionné avec légumes', 'type' => TypeMet::PLAT, "allergenes" => [$allergenes[0]], 'nomPhoto' => 'Saumon_cru_legumes.png'],
            ['nom' => 'Poulet Vegan avec Brocolis et frites de patates douces crues', 'type' => TypeMet::PLAT, "allergenes" => [$allergenes[0]]],
            ['nom' => 'Coupe de fruits tropicaux', 'type' => TypeMet::DESSERT, "allergenes" => [$allergenes[0]], 'nomPhoto' => 'Coupe_fruit_ete.png'],




        ];

        foreach ($metsData as $data) {
            $met = new Met();
            $met->setNom($data['nom']);
            $met->setType($data['type']);
            foreach ($data['allergenes'] as $allergene) {
                $met->addAllergene($allergene);
            }
            $met->setNomPhoto($data['nomPhoto'] ?? null);

            $this->entityManager->persist($met);

            $mets[] = $met;
        }
        $themes = [];
        $themesData = ['Classique', 'Noël', 'Automne'];
        foreach ($themesData as $nom) {
            $theme = new Theme();
            $theme->setNom($nom);

            $this->entityManager->persist($theme);

            $themes[] = $theme;
        }

        $regimes = [];
        $regimesData = ['Végétarien', 'Omnivore'];
        foreach ($regimesData as $libelle) {
            $regime = new Regime();
            $regime->setLibelle($libelle);

            $this->entityManager->persist($regime);

            $regimes[] = $regime;
        }
        $menusData = [
            [
                'titre' => 'Menu d\'Automne omnivore',
                'prixParPersonne' => 18.50,
                'nombrePersonneMinimum' => 2,
                'description' => 'Ce menu est composé de plats chauds et consistants et propose des entrées
                    chaudes avec des légumes de saison et des viandes sélectionnées.',
                'themes' => [2],
                'regimes' => [1,0],
                'mets' => [0, 1, 2, 3, 4, 5, 6, 7],
                'quantiteRestante' => 5,
            ],
            [
                'titre' => 'Menu de noël',
                'prixParPersonne' => 20,
                'nombrePersonneMinimum' => 2,
                'description' => 'ce menu est composé de plats et entrées particulièrement élaborés et délicieux qui seront parfaits pour vos fêtes de fin d\'année.',
                'themes' => [1],
                'regimes' => [1,],
                'mets' => [8, 9, 2, 10, 11, 12, 13, 14],
                'quantiteRestante' => 5,
            ],
            [
                'titre' => 'Menu d\'été',
                'prixParPersonne' => 15,
                'nombrePersonneMinimum' => 2,
                'description' => 'ce menu est composé de plats chauds et consistants et propose des entrées chaudes avec des légumes de saison et des viandes sélectionnées',
                'themes' => [1],
                'regimes' => [1,],
                'mets' => [15,9, 16, 17, 18, 19, 13, 20],
                'quantiteRestante' => 5,
            ]

            /* ,
             [
                 'name' => 'Menu Gourmand',
                 'price' => 26.00,
                 'description' => 'Entrée + plat + dessert maison',
                 'isAvailable' => true,
             ],
             [
                 'name' => 'Menu Végétarien',
                 'price' => 21.00,
                 'description' => 'Assiette de saison + dessert',
                 'isAvailable' => true,
             ],*/
        ];

        $menuRepository = $this->entityManager->getRepository(Menu::class);
        $added = 0;

        foreach ($menusData as $data) {
            if ($menuRepository->findOneBy(['titre' => $data['titre']])) {
                continue;
            }

            $menu = new Menu();
            $menu->setTitre($data['titre']);
            $menu->setPrixParPersonne($data['prixParPersonne']);
            $menu->setDescription($data['description']);
            $menu->setNombrePersonneMinimum($data['nombrePersonneMinimum']);
            $menu->setQuantiteRestante($data['quantiteRestante']);

            foreach ($data['mets'] as $metIndex) {
                $menu->addMet($mets[$metIndex]);
            }
            foreach ($data['themes'] as $themeIndex) {
                $menu->addTheme($themes[$themeIndex]);
            }
            foreach ($data['regimes'] as $regimeIndex) {
                $menu->addRegime($regimes[$regimeIndex]);
            }
            $this->entityManager->persist($menu);
            $added++;
        }

        $this->entityManager->flush();

        $output->writeln(sprintf('<info>%d menu(x) ajouté(s).</info>', $added));

        return Command::SUCCESS;
    }
}
