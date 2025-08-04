<?php

namespace App\Form;

use App\Entity\Don;
use App\Entity\Projet;
use App\Entity\TypeDon;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class DonForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('date')
            ->add('relation', EntityType::class, [
                'class' => Projet::class,
                'choice_label' => 'nom',
                'label' => 'Projet',
                'required' => true,
                'constraints' => [
                    new NotBlank(['message' => 'Veuillez sélectionner un projet']),
                ],
            ])
            ->add('typeDon', EntityType::class, [
                'class' => TypeDon::class,
                'choice_label' => 'libelle',
                'placeholder' => 'Choisir un type de don',
                'label' => 'Type de don',
                'required' => true,
                'constraints' => [
                    new NotBlank(['message' => 'Veuillez choisir un type de don']),
                ],
            ])
            ->add('montant', MoneyType::class, [
                'label' => 'Montant du don',
                'required' => false,
                'currency' => 'XOF',
                'attr' => [
                    'placeholder' => 'Montant en FCFA',
                ],
            ])
            ->add('description', TextType::class, [
                'label' => 'Description du don',
                'required' => false,
                'attr' => [
                    'placeholder' => 'Décrivez brièvement votre don',
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Don::class,
        ]);
    }
}
