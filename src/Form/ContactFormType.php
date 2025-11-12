<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class ContactFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'Votre nom',
                'attr' => ['placeholder' => 'Dupont'],
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Veuillez entrer votre nom.']),
                    new Assert\Length(['min' => 2, 'minMessage' => 'Votre nom doit faire au moins 2 caractères.']),
                ]
            ])
            ->add('email', EmailType::class, [
                'label' => 'Votre e-mail',
                'attr' => ['placeholder' => 'exemple@domaine.com'],
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Veuillez entrer votre e-mail.']),
                    new Assert\Email(['message' => 'L\'adresse e-mail n\'est pas valide.']),
                ]
            ])
            ->add('sujet', TextType::class, [
                'label' => 'Sujet du message',
                'attr' => ['placeholder' => 'Demande d\'information'],
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Veuillez entrer un sujet.']),
                ]
            ])
            ->add('message', TextareaType::class, [
                'label' => 'Votre message',
                'attr' => ['rows' => 6, 'placeholder' => 'Écrivez votre message ici...'],
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Veuillez entrer votre message.']),
                ]
            ])
            ->add('envoyer', SubmitType::class, [
                'label' => 'Envoyer le message',
                'attr' => ['class' => 'btn btn-primary mt-3'] // Styles Bootstrap
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            // Configurez vos options de formulaire ici si nécessaire
        ]);
    }
}
