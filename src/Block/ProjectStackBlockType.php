<?php

namespace App\Block;

use App\Entity\Block\ProjectStackBlock;
use App\Form\Type\Block\ProjectStackBlockType as ProjectStackBlockFormType;
use Enhavo\Bundle\BlockBundle\Block\AbstractBlockType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProjectStackBlockType extends AbstractBlockType
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'model' => ProjectStackBlock::class,
            'form' => ProjectStackBlockFormType::class,
            'template' => 'theme/block/project-stack.html.twig',
            'label' => 'Project stack',
            'translationDomain' => null,
            'groups' => ['layout'],
        ]);
    }

    public static function getName(): ?string
    {
        return 'project_stack';
    }
}
