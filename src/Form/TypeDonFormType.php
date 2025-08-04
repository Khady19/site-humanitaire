<?php

namespace App\Form;

use App\Entity\TypeDon;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\NotBlank;

class TypeDonFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('libelle', TextType::class, [
                'label' => 'Libellé',
                'constraints' => [
                    new NotBlank([
                        'message' => 'Le libellé est obligatoire',
                    ]),
                ],
                'attr' => [
                    'placeholder' => 'Ex: Financier, Matériel, etc.',
                ],
            ])
        ;
    }


}
