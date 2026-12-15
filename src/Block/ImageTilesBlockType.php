<?php

namespace App\Block;

use App\Entity\Block\ImageTilesBlock;
use App\Form\Type\Block\ImageTilesBlockType as ImageTilesBlockFormType;
use Enhavo\Bundle\BlockBundle\Block\AbstractBlockType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ImageTilesBlockType extends AbstractBlockType
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'model' => ImageTilesBlock::class,
            'form' => ImageTilesBlockFormType::class,
            'template' => 'theme/block/image-tiles.html.twig',
            'label' => 'Image tiles',
            'translationDomain' => null,
            'groups' => ['layout'],
        ]);
    }

    public static function getName(): ?string
    {
        return 'image_tiles';
    }
}
