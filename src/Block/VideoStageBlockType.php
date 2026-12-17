<?php

namespace App\Block;

use App\Entity\Block\VideoStageBlock;
use App\Form\Type\Block\VideoStageBlockType as VideoStageBlockFormType;
use Enhavo\Bundle\BlockBundle\Block\AbstractBlockType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class VideoStageBlockType extends AbstractBlockType
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'model' => VideoStageBlock::class,
            'form' => VideoStageBlockFormType::class,
            'template' => 'theme/block/video-stage.html.twig',
            'label' => 'Video',
            'translationDomain' => null,
            'groups' => ['layout'],
        ]);
    }

    public static function getName(): ?string
    {
        return 'video_stage';
    }
}
