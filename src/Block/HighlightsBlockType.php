<?php

namespace App\Block;

use App\Entity\Block\HighlightsBlock;
use App\Form\Type\Block\HighlightsBlockType as HighlightsBlockFormType;
use Enhavo\Bundle\BlockBundle\Block\AbstractBlockType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class HighlightsBlockType extends AbstractBlockType
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'model' => HighlightsBlock::class,
            'form' => HighlightsBlockFormType::class,
            'template' => 'theme/block/highlights.html.twig',
            'label' => 'Highlights',
            'translationDomain' => null,
            'groups' => ['layout'],
        ]);
    }

    public static function getName(): ?string
    {
        return 'highlights';
    }
}
