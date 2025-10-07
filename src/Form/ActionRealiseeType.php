<?php

namespace App\Form;

use App\Entity\ActionRealisee;
use App\Entity\Projet;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Constraints\All;
use Symfony\Component\Validator\Constraints\File;

class ActionRealiseeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titre', TextType::class, [
                'label' => 'Titre de l\'action',
                'required' => true,
                'attr' => [
                    'placeholder' => 'Ex: Partenariat avec la Fondation ISPRIC – Opération Ramadan 2024'
                ]
            ])
            ->add('dateDebut', DateType::class, [
                'widget' => 'single_text',
                'label' => 'Date de début',
                'required' => true,
                'html5' => true,
                'attr' => [
                    'class' => 'js-datepicker',
                    'placeholder' => 'YYYY-MM-DD'
                ]
            ])
            ->add('dateFin', DateType::class, [
                'widget' => 'single_text',
                'label' => 'Date de fin',
                'required' => false,
                'html5' => true,
                'attr' => [
                    'class' => 'js-datepicker',
                    'placeholder' => 'YYYY-MM-DD (optionnel)'
                ]
            ])
            ->add('lieu', TextType::class, [
                'label' => 'Lieu',
                'required' => true,
                'attr' => [
                    'placeholder' => 'Ex: Faladié, Bamako'
                ]
            ])
            ->add('contexte', TextareaType::class, [
                'label' => 'Contexte',
                'required' => true,
                'attr' => [
                    'rows' => 4,
                    'placeholder' => 'Brève explication du pourquoi de l\'action'
                ]
            ])
            ->add('objectif', TextareaType::class, [
                'label' => 'Objectif',
                'required' => true,
                'attr' => [
                    'rows' => 4,
                    'placeholder' => 'Ce que l\'action cherche à atteindre'
                ]
            ])
            ->add('activites', TextareaType::class, [
                'label' => 'Activités / Dons effectués',
                'required' => true,
                'attr' => [
                    'rows' => 4,
                    'placeholder' => 'Détails concrets (quantités, montants, types de dons, etc.)'
                ]
            ])
            ->add('montantTotal', MoneyType::class, [
                'label' => 'Montant total dépensé (FCFA)',
                'required' => false,
                'currency' => 'XOF',
                'scale' => 0,
                'attr' => [
                    'placeholder' => 'Ex: 65000'
                ]
            ])
            ->add('partenaires', TextType::class, [
                'label' => 'Partenaires impliqués',
                'required' => false,
                'attr' => [
                    'placeholder' => 'Ex: Fondation ISPRIC'
                ]
            ])
            ->add('bilan', TextareaType::class, [
                'label' => 'Message / Impact / Bilan',
                'required' => false,
                'attr' => [
                    'rows' => 4,
                    'placeholder' => 'Message solidaire ou conclusion'
                ]
            ])
            ->add('projet', EntityType::class, [
                'class' => Projet::class,
                'choice_label' => 'nom',
                'label' => 'Projet associé',
                'required' => false,
                'placeholder' => 'Sélectionnez un projet (optionnel)'
            ])
            ->add('statut', ChoiceType::class, [
                'label' => 'Statut',
                'choices' => [
                    'Réalisée' => 'realisee',
                    'En cours' => 'en_cours',
                    'Planifiée' => 'planifiee'
                ],
                'required' => true,
                'expanded' => false,
                'multiple' => false,
                'data' => 'realisee'
            ])
            ->add('photos', FileType::class, [
                'label' => 'Médias (optionnel)',
                'mapped' => false,
                'required' => false,
                'multiple' => true,
                'constraints' => [
                    new All([
                        'constraints' => [
                            new File([
                                'maxSize' => '5M',
                                'mimeTypes' => [
                                    'image/jpeg',
                                    'image/png',
                                    'image/webp',
                                ],
                                'mimeTypesMessage' => 'Merci d\'uploader une image valide (JPG, PNG, WEBP)',
                            ])
                        ]
                    ])
                ],
            ])
            ->add('temoignages', TextareaType::class, [
                'label' => 'Témoignages (optionnel)',
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ActionRealisee::class,
        ]);
    }
} 