<?php

namespace App\Block;

use App\Entity\Block\ProjectTableBlock;
use App\Form\Type\Block\ProjectTableBlockType as ProjectTableBlockFormType;
use Enhavo\Bundle\BlockBundle\Block\AbstractBlockType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProjectTableBlockType extends AbstractBlockType
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'model' => ProjectTableBlock::class,
            'form' => ProjectTableBlockFormType::class,
            'template' => 'theme/block/project-table.html.twig',
            'label' => 'Project table',
            'translationDomain' => null,
            'groups' => ['layout'],
        ]);
    }

    public static function getName(): ?string
    {
        return 'project_table';
    }
}
