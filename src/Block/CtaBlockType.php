<?php

namespace App\Block;

use App\Entity\Block\CtaBlock;
use App\Form\Type\Block\CtaBlockType as CtaBlockFormType;
use Enhavo\Bundle\BlockBundle\Block\AbstractBlockType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CtaBlockType extends AbstractBlockType
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'model' => CtaBlock::class,
            'form' => CtaBlockFormType::class,
            'template' => 'theme/block/cta.html.twig',
            'label' => 'Breaker',
            'translationDomain' => null,
            'groups' => ['layout'],
        ]);
    }

    public static function getName(): ?string
    {
        return 'cta';
    }
}
