<?php

namespace App\Form;

use App\Entity\Projet;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints as Assert;

class ProjetType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom du projet',
                'required' => true,
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Le nom du projet est obligatoire']),
                    new Assert\Length([
                        'min' => 3,
                        'max' => 255,
                        'minMessage' => 'Le nom doit avoir au moins {{ limit }} caractères',
                        'maxMessage' => 'Le nom ne peut pas avoir plus de {{ limit }} caractères'
                    ])
                ]
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'required' => true,
                'constraints' => [
                    new Assert\NotBlank(['message' => 'La description est obligatoire'])
                ]
            ])
            ->add('dateDebut', DateTimeType::class, [
                'label' => 'Date de début',
                'widget' => 'single_text',
                'required' => true,
                'constraints' => [
                    new Assert\NotBlank(['message' => 'La date de début est obligatoire'])
                ]
            ])
            ->add('dateFin', DateTimeType::class, [
                'label' => 'Date de fin',
                'widget' => 'single_text',
                'required' => true,
                'constraints' => [
                    new Assert\NotBlank(['message' => 'La date de fin est obligatoire'])
                ]
            ])
            ->add('localisation', TextType::class, [
                'label' => 'Localisation',
                'required' => true,
                'constraints' => [
                    new Assert\NotBlank(['message' => 'La localisation est obligatoire'])
                ]
            ])
            ->add('beneficiaires', TextType::class, [
                'label' => 'Bénéficiaires',
                'required' => true,
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Les bénéficiaires sont obligatoires'])
                ]
            ])
            ->add('statut', ChoiceType::class, [
                'label' => 'Statut',
                'choices' => [
                    'En cours' => 'en_cours',
                    'Terminé' => 'termine',
                    'En attente' => 'en_attente',
                    'Annulé' => 'annule'
                ],
                'required' => true,
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Le statut est obligatoire'])
                ]
            ])
            ->add('relation', ChoiceType::class, [
                'label' => 'Catégorie',
                'required' => true,
                'choices' => [], // Les catégories seront ajoutées dynamiquement
                'constraints' => [
                    new Assert\NotBlank(['message' => 'La catégorie est obligatoire'])
                ]
            ])
            ->add('photos', FileType::class, [
                'label' => 'Photos du projet',
                'multiple' => true,
                'mapped' => false,
                'required' => false,
                'constraints' => [
                    new Assert\All([
                        new Assert\File([
                            'maxSize' => '5M',
                            'mimeTypes' => [
                                'image/jpeg',
                                'image/png',
                                'image/gif',
                            ],
                            'mimeTypesMessage' => 'Veuillez uploader une image valide (JPG, PNG ou GIF)',
                        ])
                    ])
                ],
                'help' => 'Vous pouvez sélectionner plusieurs images. Formats acceptés : JPG, PNG, GIF (max 5MB par image)',
            ])
            ->add('soumettre', SubmitType::class, [
                'label' => 'Enregistrer',
                'attr' => ['class' => 'btn btn-primary']
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Projet::class,
        ]);
    }
}
