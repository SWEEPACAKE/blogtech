<?php

namespace App\Twig\Extension;

use App\Repository\CategoryRepository;
use Twig\Extension\AbstractExtension;
use Twig\Extension\GlobalsInterface;

class MenuExtension extends AbstractExtension implements GlobalsInterface
{
        // Injection du Repository correspondant
    public function __construct(private CategoryRepository $categorieRepository) {}
    // Puis on surcharge la fonction getGlobals en lui passant ce que l'on veut dedans.
    public function getGlobals() :array {
        return [
            'categories_menu' => $this->categorieRepository->findAll()
        ];
    }
}


