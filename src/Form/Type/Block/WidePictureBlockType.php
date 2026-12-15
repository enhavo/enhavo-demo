<?php

namespace App\Form\Type\Block;

use App\Entity\Block\WidePictureBlock;
use Enhavo\Bundle\MediaBundle\Form\Type\MediaType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class WidePictureBlockType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('picture', MediaType::class, [
            'label' => 'Picture',
            'help' => 'Supported formats are jpeg, gif, png, webp',
            'multiple' => false,
            'upload' => false,
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => WidePictureBlock::class,
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'app_wide_picture_block';
    }
}
