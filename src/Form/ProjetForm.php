<?php

namespace App\Form;

use App\Entity\CategorieProjet;
use App\Entity\Projet;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\All;
use Symfony\Component\Validator\Constraints\File;

class ProjetForm extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', null, [
                'label' => 'Nom du projet',
                'attr' => ['placeholder' => 'Ex: Construction d\'un puits d\'eau'],
                'help' => 'Entrez un nom descriptif pour votre projet',
            ])
            ->add('description', null, [
                'label' => 'Description détaillée',
                'attr' => ['rows' => 5],
                'help' => 'Décrivez en détail les objectifs et l\'impact de votre projet',
            ])
            ->add('dateDebut', null, [
                'label' => 'Date de début',
                'widget' => 'single_text',
                'html5' => true,
                'help' => 'Date prévue du début du projet',
            ])
            ->add('dateFin', null, [
                'label' => 'Date de fin',
                'widget' => 'single_text',
                'html5' => true,
                'help' => 'Date prévue de la fin du projet',
            ])
            ->add('categorie', EntityType::class, [
                'class' => CategorieProjet::class,
                'choice_label' => 'nom',
                'label' => 'Catégorie du projet',
                'help' => 'Choisissez la catégorie qui correspond le mieux à votre projet',
            ])
            ->add('localisation', null, [
                'label' => 'Localisation',
                'attr' => ['placeholder' => 'Ex: Bamako, Mali'],
                'help' => 'Ville et pays où se déroule le projet',
            ])
            ->add('beneficiaires', null, [
                'label' => 'Bénéficiaires',
                'attr' => ['placeholder' => 'Ex: 500 personnes'],
                'help' => 'Nombre ou description des bénéficiaires du projet',
            ])
            ->add('statut', null, [
                'label' => 'Statut du projet',
                'attr' => ['placeholder' => 'Ex: En cours, Terminé, Planifié'],
                'help' => 'État actuel du projet',
            ])
            ->add('photos', FileType::class, [
                'label' => 'Photos (optionnel)',
                'mapped' => false,
                'multiple' => true,
                'required' => false,
                'constraints' => [
                    new All([
                        new File([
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
            ->add('images', CollectionType::class, [
                'entry_type' => ImageProjetType::class,
                'entry_options' => ['label' => false],
                'allow_add' => true,
                'allow_delete' => true,
                'by_reference' => false,
                'label' => 'Images du projet',
                'help' => 'Ajoutez des images pour illustrer votre projet',
                'required' => false,
            ])
            ->add('soumettre', SubmitType::class, [
                'label' => 'Enregistrer',
                'attr' => [
                    'class' => 'btn btn-primary',
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Projet::class,
        ]);
    }
}
