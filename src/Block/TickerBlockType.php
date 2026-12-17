<?php

namespace App\Block;

use App\Entity\Block\TickerBlock;
use App\Form\Type\Block\TickerBlockType as TickerBlockFormType;
use Enhavo\Bundle\BlockBundle\Block\AbstractBlockType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TickerBlockType extends AbstractBlockType
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'model' => TickerBlock::class,
            'form' => TickerBlockFormType::class,
            'template' => 'theme/block/ticker.html.twig',
            'label' => 'Ticker',
            'translationDomain' => null,
            'groups' => ['layout'],
        ]);
    }

    public static function getName(): ?string
    {
        return 'ticker';
    }
}
