<?php

namespace App\Form;

use App\Entity\ActionRealisee;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\All;
use Symfony\Component\Validator\Constraints\File;

class ActionRealiseeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('date', DateType::class, [
                'widget' => 'single_text',
                'label' => 'Date de l\'action',
            ])
            ->add('lieu', TextType::class, [
                'label' => 'Lieu',
            ])
            ->add('type', ChoiceType::class, [
                'label' => 'Type d\'aide ou de don',
                'choices' => [
                    'Financier' => 'financier',
                    'Matériel' => 'materiel',
                    'Humain' => 'humain',
                    'Don alimentaire' => 'alimentaire',
                    'Don de sang' => 'sang',
                ],
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description détaillée',
            ])
            ->add('beneficiaires', TextareaType::class, [
                'label' => 'Bénéficiaires',
            ])
            ->add('photos', FileType::class, [
                'label' => 'Photos (optionnel)',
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