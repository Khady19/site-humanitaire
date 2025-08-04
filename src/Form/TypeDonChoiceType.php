<?php

namespace App\Form;

use App\Entity\TypeDon;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Validator\Constraints\NotBlank;

class TypeDonChoiceType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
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
            ->add('description', TextType::class, [
                'label' => 'Description du don',
                'required' => false,
                'attr' => [
                    'placeholder' => 'Décrivez brièvement votre don (optionnel)',
                ],
            ])
        ;
    }

    public function getParent(): string
    {
        return ChoiceType::class;
    }
}
