<?php

namespace App\Form\Type\Block;

use App\Entity\Block\ProjectStackBlock;
use Enhavo\Bundle\FormBundle\Form\Type\HeadLineType;
use Enhavo\Bundle\FormBundle\Form\Type\ListType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProjectStackBlockType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('headline', HeadLineType::class, [
            'label' => 'Headline',
        ]);
        $builder->add('linkLabel', TextType::class, []);
        $builder->add('linkUrl', TextType::class, []);
        $builder->add('items', ListType::class, [
            'sortable' => true,
            'entry_type' => ProjectStackBlockItemType::class,
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ProjectStackBlock::class,
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'app_project_stack_block';
    }
}
