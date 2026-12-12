<?php

namespace App\Enum;

enum TypeMet: string
{
    case ENTREE = 'entree';
    case PLAT = 'plat';
    case DESSERT = 'dessert';

    public function label(): string
    {
        return match ($this) {
            self::ENTREE => 'Entrées',
            self::PLAT => 'Plats',
            self::DESSERT => 'Desserts',
        };
    }
}
