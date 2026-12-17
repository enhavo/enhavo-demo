<?php

namespace App\Block;

use App\Entity\Block\FaqBlock;
use App\Form\Type\Block\FaqBlockType as FaqBlockFormType;
use Enhavo\Bundle\BlockBundle\Block\AbstractBlockType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class FaqBlockType extends AbstractBlockType
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'model' => FaqBlock::class,
            'form' => FaqBlockFormType::class,
            'template' => 'theme/block/faq.html.twig',
            'label' => 'FAQ',
            'translationDomain' => null,
            'groups' => ['layout'],
        ]);
    }

    public static function getName(): ?string
    {
        return 'faq';
    }
}
