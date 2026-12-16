<?php

namespace App\Form\Type\Media;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;

class PictureParametersType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('alt', PictureParameterType::class, [
            'label' => 'Alt',
        ]);
        $builder->add('title', PictureParameterType::class, [
            'label' => 'Title',
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'app_picture_parameters';
    }
}
