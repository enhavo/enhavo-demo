<?php

namespace App\Form\Type\Admin;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ContactFormBlockType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        foreach (['name', 'email', 'company', 'projectType'] as $field) {
            $builder->add($field, TextType::class, [
                'attr' => [
                    'disabled' => true,
                ],
            ]);
        }

        $builder->add('message', TextareaType::class, [
            'attr' => [
                'disabled' => true,
                'rows' => 8,
            ],
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([]);
    }
}
