<?php

namespace App\Form\Type\Block;

use App\Entity\Block\IconListBlock;
use Enhavo\Bundle\FormBundle\Form\Type\HeadLineType;
use Enhavo\Bundle\FormBundle\Form\Type\ListType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class IconListBlockType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('headline', HeadLineType::class, [
            'label' => 'Headline',
        ]);
        $builder->add('items', ListType::class, [
            'sortable' => true,
            'entry_type' => IconListBlockItemType::class,
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => IconListBlock::class,
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'app_icon_list_block';
    }
}
