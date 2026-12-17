<?php

namespace App\Form\Type\Block;

use App\Entity\Block\CtaBlock;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CtaBlockType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('look', ChoiceType::class, [
            'expanded' => 1,
            'choices' => [
                'Dark' => 'dark',
                'Accent' => 'accent',
            ],
        ]);
        $builder->add('overline', TextType::class, []);
        $builder->add('text', TextType::class, [
            'help' => 'Wrap words in *asterisks* to set them in the serif accent font',
        ]);
        $builder->add('buttonLabel', TextType::class, []);
        $builder->add('buttonUrl', TextType::class, []);
        $builder->add('buttonTarget', ChoiceType::class, [
            'expanded' => 1,
            'choices' => [
                'self' => '_self',
                'blank' => '_blank',
            ],
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => CtaBlock::class,
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'app_cta_block';
    }
}
