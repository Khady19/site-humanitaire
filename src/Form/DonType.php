<?php

namespace App\Form;

use App\Entity\Don;
use App\Entity\Projet;
use App\Entity\TypeDon;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Positive;
use Symfony\Component\Validator\Constraints\PositiveOrZero;
use Symfony\Component\Validator\Constraints\Type;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;

class DonType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('date', DateType::class, [
                'widget' => 'single_text',
                'label' => 'Date du don',
                'required' => true,
            ])
            ->add('montant', MoneyType::class, [
                'label' => 'Montant',
                'required' => true,
                'currency' => 'XOF',
                'divisor' => 100,
                'constraints' => [
                    new NotBlank(),
                    new Positive()
                ],
                'attr' => [
                    'min' => 0.01,
                    'step' => '0.01'
                ]
            ])
            ->add('typeDon', EntityType::class, [
                'class' => TypeDon::class,
                'choice_label' => 'libelle',
                'label' => 'Type de don',
                'required' => true,
            ])
            ->add('projet', EntityType::class, [
                'class' => Projet::class,
                'choice_label' => 'nom',
                'label' => 'Projet',
                'required' => true,
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description du matériel',
                'required' => false,
                'constraints' => [
                    new Type('string')
                ]
            ])
            ->addEventListener(FormEvents::PRE_SET_DATA, function (FormEvent $event) {
                $don = $event->getData();
                $form = $event->getForm();

                // Si ce n'est pas un don matériel, masquer le champ description
                if ($don && $don->getTypeDon() && $don->getTypeDon()->getLibelle() !== 'Matériel') {
                    $form->get('description')->setRequired(false);
                }
            })
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Don::class,
        ]);
    }
}
