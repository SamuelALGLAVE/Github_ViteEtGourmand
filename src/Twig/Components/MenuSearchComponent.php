<?php

namespace App\Twig\Components;

use App\Repository\MenuRepository;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent('menuSearch')]
class MenuSearchComponent
{
    use DefaultActionTrait;

    // url: true permet en plus de garder le filtre dans l'URL (optionnel mais recommandé)
    #[LiveProp(writable: true, url: true)]
    public ?string $price = null;

    #[LiveProp(writable: true, url: true)]
    public ?string $status = null;

    public function __construct(
        private MenuRepository $menuRepository,
    ) {
    }

    // Récupère les produits filtrés à chaque re-rendu du composant
    public function getMenus(): array
    {
        $maxPrice = ($this->price !== null && $this->price !== '' && $this->price !== 'noxMaxPrice' && ctype_digit($this->price))
            ? (int) $this->price
            : null;

        return $this->menuRepository->findByFilters($maxPrice);


    }


}
