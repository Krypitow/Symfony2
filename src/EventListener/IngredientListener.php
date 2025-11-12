<?php

namespace App\EventListener;

use App\Entity\Ingredient;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsEntityListener;
use Doctrine\ORM\Events;
use Doctrine\Persistence\Event\LifecycleEventArgs;
use Symfony\Component\String\Slugger\SluggerInterface;

// 1. ON AJOUTE L'ÉVÉNEMENT PrePersist À LA LISTE DES ÉCOUTEURS
#[AsEntityListener(event: Events::preUpdate, method: 'preUpdate', entity: Ingredient::class)]
#[AsEntityListener(event: Events::prePersist, method: 'prePersist', entity: Ingredient::class)]
class IngredientListener
{
    private SluggerInterface $slugger;

    public function __construct(SluggerInterface $slugger)
    {
        $this->slugger = $slugger;
    }

    public function prePersist(Ingredient $ingredient, LifecycleEventArgs $event): void
    {

        $ingredient->setCreatedAt(new \DateTimeImmutable());
        $ingredient->setUpdatedAt(new \DateTimeImmutable());


        $ingredient->setSlug($this->slugger->slug($ingredient->getNom())->lower());
    }

    public function preUpdate(Ingredient $ingredient, LifecycleEventArgs $event): void
    {
        $ingredient->setUpdatedAt(new \DateTimeImmutable());

        $ingredient->setSlug($this->slugger->slug($ingredient->getNom())->lower());
    }
}
