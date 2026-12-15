<?php

namespace App\Block;

use App\Entity\Block\IconListBlock;
use App\Form\Type\Block\IconListBlockType as IconListBlockFormType;
use Enhavo\Bundle\BlockBundle\Block\AbstractBlockType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class IconListBlockType extends AbstractBlockType
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'model' => IconListBlock::class,
            'form' => IconListBlockFormType::class,
            'template' => 'theme/block/icon-list.html.twig',
            'label' => 'Icon list',
            'translationDomain' => null,
            'groups' => ['layout'],
        ]);
    }

    public static function getName(): ?string
    {
        return 'icon_list';
    }
}
