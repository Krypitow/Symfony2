<?php

namespace App\Form;

use App\Entity\Ingredient;
use App\Entity\Recette;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\RangeType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;


class RecetteFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
{
    $builder
        ->add('nom', TextType::class, [
            'label' => 'Nom de la recette',
            'attr' => [
                'class' => 'block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm mb-4'
            ]
        ])
        ->add('temps', IntegerType::class, [
            'label' => 'Temps de préparation (en minutes)',
            'attr' => [
                'class' => 'block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm mb-4'
            ]
        ])
        ->add('description', TextareaType::class, [
            'label' => 'Description de la recette',
            'attr' => [
                'class' => 'block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm mb-4',
                'rows' => 4
            ]
        ])
        ->add('prix', MoneyType::class, [
            'label' => 'Prix (€)',
            'required' => false,
            'attr' => [
                'class' => 'block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm mb-4'
            ]
        ])
        ->add('difficulte', RangeType::class, [
            'label' => 'Difficulté (de 1 à 5)',
            'required' => false,
            'attr' => [
                'class' => 'w-full accent-indigo-500 mb-4',
                'min' => 1,
                'max' => 5
            ]
        ])
        ->add('ingredients', EntityType::class, [
            'label' => 'Ingrédients',
            'class' => Ingredient::class,
            'choice_label' => 'nom',
            'multiple' => true,
            'attr' => [
                'class' => 'block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm mb-4'
            ]
        ])
        ->add('submit', SubmitType::class, [
            'label' => 'Créer la recette',
            'attr' => [
                'class' => 'inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 mt-6'
            ]
        ]);
}

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Recette::class,
        ]);
    }
}
