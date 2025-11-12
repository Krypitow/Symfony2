<?php

namespace App\Form;

use App\Entity\Ingredient;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Validator\Constraints as Assert;

class IngredientFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
            'help' => 'Le nom doit contenir uniquement des lettres.',
            'constraints' => [
                new Assert\NotBlank([
                    'message' => 'Le champ nom est obligatoire.',
                ]),
            ],
        ])
        ->add('prix', NumberType::class, [
            'help' => 'Saisissez un prix en chiffres uniquement.',
            'constraints' => [
                new Assert\NotBlank([
                    'message' => 'Le champ prix est obligatoire.',
                ]),
                new Assert\PositiveOrZero([
                    'message' => 'Le prix doit être un nombre positif.',
                ]),
            ],
        ])

            ->add('save', SubmitType::class, [
            'label' => 'Enregistrer',
        ]);
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Ingredient::class,
        ]);
    }
}
