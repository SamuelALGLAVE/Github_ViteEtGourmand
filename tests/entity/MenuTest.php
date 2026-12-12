<?php

namespace App\Tests\entity;

use App\Entity\Menu\Menu;
use PHPUnit\Framework\TestCase;

class MenuTest extends TestCase
{
    public function testGetName(): void
    {
        $menu = new Menu();

        $menu->setTitre('Menu du jour');

        $this->assertSame(
            'Menu du jour',
            $menu->getTitre()
        );
    }
}

