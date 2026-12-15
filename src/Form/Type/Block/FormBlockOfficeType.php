<?php

namespace App\Form\Type\Block;

use App\Entity\Block\FormBlockOffice;
use Enhavo\Bundle\FormBundle\Form\Type\PositionType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class FormBlockOfficeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('position', PositionType::class, []);
        $builder->add('city', TextType::class, []);
        $builder->add('address', TextType::class, []);
        $builder->add('phone', TextType::class, []);
        $builder->add('email', TextType::class, []);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => FormBlockOffice::class,
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'app_form_block_office';
    }
}
