<?php

namespace App\Block;

use App\Entity\Block\StepsBlock;
use App\Form\Type\Block\StepsBlockType as StepsBlockFormType;
use Enhavo\Bundle\BlockBundle\Block\AbstractBlockType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class StepsBlockType extends AbstractBlockType
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'model' => StepsBlock::class,
            'form' => StepsBlockFormType::class,
            'template' => 'theme/block/steps.html.twig',
            'label' => 'Steps',
            'translationDomain' => null,
            'groups' => ['layout'],
        ]);
    }

    public static function getName(): ?string
    {
        return 'steps';
    }
}
