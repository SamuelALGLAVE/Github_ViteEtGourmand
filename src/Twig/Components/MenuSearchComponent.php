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
    public ?string $minPrice = null;

    #[LiveProp(writable: true, url: true)]
    public ?string $maxPrice = null;

    #[LiveProp(writable: true, url: true)]
    public ?string $theme = null;

    #[LiveProp(writable: true, url: true)]
    public ?string $regime = null;

    #[LiveProp(writable: true, url: true)]
    public ?int $guest = null;

    public function __construct(
        private MenuRepository $menuRepository,
    ) {
    }

    // Récupère les produits filtrés à chaque re-rendu du composant
    public function getMenus(): array
    {
        $selectMaxPrice = ($this->price !== null && $this->price !== '' && $this->price !== 'noxMaxPrice' && ctype_digit($this->price))
            ? (int) $this->price
            : null;

        $minPrice = ($this->minPrice !== null && $this->minPrice !== '' && ctype_digit($this->minPrice))
            ? (int) $this->minPrice
            : null;

        $sliderMaxPrice = ($this->maxPrice !== null && $this->maxPrice !== '' && ctype_digit($this->maxPrice))
            ? (int) $this->maxPrice
            : null;

        // Priorise le prix max le plus petit entre le menu déroulant et le slider
        $effectiveMaxPrice = match (true) {
            $selectMaxPrice !== null && $sliderMaxPrice !== null => min($selectMaxPrice, $sliderMaxPrice),
            $selectMaxPrice !== null => $selectMaxPrice,
            default => $sliderMaxPrice,
        };

        $theme = ($this->theme !== null && $this->theme !== '' && $this->theme !== 'noThemeSelected')
            ? $this->theme
            : null;

        $regime = ($this->regime !== null && $this->regime !== '' && $this->regime !== 'noDietSelected')
            ? $this->regime
            : null;

        $nombrePersonneMinimum = ($this->guest !== null && $this->guest >0 )
            ? $this->guest
            : null;

        return $this->menuRepository->findByFilters(minPrice: $minPrice, maxPrice: $effectiveMaxPrice, theme: $theme, regime: $regime, guest: $nombrePersonneMinimum);


    }


}
