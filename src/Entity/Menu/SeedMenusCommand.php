<?php

namespace App\Command;

use App\Entity\Menu;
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
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $menusData = [
            [
                'titre' => 'Menu d\'Automne omnivore',
                'prixParPersonne' => 18.50,
                'nombrePersonneMinimum' => 2,
                'description' => 'Description : Description : ce menu est composé de plats chauds et consistants et propose des entrées
                    chaudes avec des légumes de saison et des viandes sélectionnées.',
                '$quantiteRestante' => 5,
            ],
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
            ],
        ];

        $menuRepository = $this->entityManager->getRepository(Menu::class);
        $added = 0;

        foreach ($menusData as $data) {
            // Évite de créer un doublon si la commande est relancée
            if ($menuRepository->findOneBy(['name' => $data['name']])) {
                continue;
            }

            $menu = new Menu();
            $menu->setName($data['name']);
            $menu->setPrice($data['price']);
            $menu->setDescription($data['description']);
            $menu->setIsAvailable($data['isAvailable']);

            $this->entityManager->persist($menu);
            $added++;
        }

        $this->entityManager->flush();

        $output->writeln(sprintf('<info>%d menu(x) ajouté(s).</info>', $added));

        return Command::SUCCESS;
    }
}
