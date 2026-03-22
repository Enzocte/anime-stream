<?php
namespace App\DataFixtures;

use App\Entity\Categories;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class CategorieFixtures extends Fixture
{
    public function load(ObjectManager $manager) : void
    {
        $categories = [
            ['nom' => 'Action'],
            ['nom' => 'Aventure'],
            ['nom' => 'Comédie'],
            ['nom' => 'Drame'],
            ['nom' => 'Fantastique'],
            ['nom' => 'Horreur'],
            ['nom' => 'Mecha'],
            ['nom' => 'Mystère'],
            ['nom' => 'Psychologique'],
            ['nom' => 'Romance'],
            ['nom' => 'Science-fiction'],
            ['nom' => 'Slice of Life'],
            ['nom' => 'Surnaturel'],
            ['nom' => 'Thriller']
        ];

        foreach ($categories as $i => $categorieData) {
            $categorie = new Categories(
                null,
                $categorieData['nom']
            );

            $manager->persist($categorie);
        }

        $manager->flush();
    }
}