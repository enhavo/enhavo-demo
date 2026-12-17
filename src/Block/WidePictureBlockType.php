<?php

namespace App\Block;

use App\Entity\Block\WidePictureBlock;
use App\Form\Type\Block\WidePictureBlockType as WidePictureBlockFormType;
use Enhavo\Bundle\BlockBundle\Block\AbstractBlockType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class WidePictureBlockType extends AbstractBlockType
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'model' => WidePictureBlock::class,
            'form' => WidePictureBlockFormType::class,
            'template' => 'theme/block/wide-picture.html.twig',
            'label' => 'Wide picture',
            'translationDomain' => null,
            'groups' => ['layout'],
        ]);
    }

    public static function getName(): ?string
    {
        return 'wide_picture';
    }
}
