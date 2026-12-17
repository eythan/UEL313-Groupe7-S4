<?php

namespace App\DataFixtures;

use App\Entity\Link;
use App\Entity\Tag;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Création des 3 tags
        $tagSymfony = new Tag();
        $tagSymfony->setName('Symfony');
        $manager->persist($tagSymfony);

        $tagPhp = new Tag();
        $tagPhp->setName('PHP');
        $manager->persist($tagPhp);

        $tagDoc = new Tag();
        $tagDoc->setName('Documentation');
        $manager->persist($tagDoc);

        // Création des 3 liens reliés aux tags
        $link1 = new Link();
        $link1->setTitle('Documentation officielle Symfony');
        $link1->setUrl('https://symfony.com/doc/current/index.html');
        $link1->setDescription('Guide complet et référence officielle du framework Symfony 7.4 LTS.');
        $link1->addTag($tagSymfony);
        $link1->addTag($tagDoc);
        $manager->persist($link1);

        $link2 = new Link();
        $link2->setTitle('Manuel officiel PHP');
        $link2->setUrl('https://www.php.net/manual/fr/');
        $link2->setDescription('Documentation officielle du langage PHP (syntaxe, fonctions et POO).');
        $link2->addTag($tagPhp);
        $link2->addTag($tagDoc);
        $manager->persist($link2);

        $link3 = new Link();
        $link3->setTitle('Doctrine ORM & Migrations');
        $link3->setUrl('https://symfony.com/doc/current/doctrine.html');
        $link3->setDescription('Gérer les entités, relations ManyToMany et migrations SQLite sous Symfony.');
        $link3->addTag($tagSymfony);
        $link3->addTag($tagPhp);
        $manager->persist($link3);

        $manager->flush();
    }
}
