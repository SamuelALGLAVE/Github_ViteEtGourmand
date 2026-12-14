<?php

namespace App\Twig\Components;

use App\Repository\CategoryRepository;
use App\Repository\MenuRepository;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent('MenuSearch')]
class MenuSearchComponent
{
    use DefaultActionTrait;

    // Cette propriété sera synchronisée avec le <select>
    // url: true permet en plus de garder le filtre dans l'URL (optionnel mais recommandé)
    #[LiveProp(writable: true, url: true)]
    public ?int $price = null;

    #[LiveProp(writable: true, url: true)]
    public ?string $status = null;

    public function __construct(private MenuRepository $menuRepository,)
    {
    }

    // Récupère les produits filtrés à chaque re-rendu du composant
    public function getMenus(): array
    {
        dump($this->price);
            return $this->menuRepository->findByFilters($this->price);


    }


}
