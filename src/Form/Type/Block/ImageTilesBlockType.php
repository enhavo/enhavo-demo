<?php

namespace App\Form\Type\Block;

use App\Entity\Block\ImageTilesBlock;
use Enhavo\Bundle\FormBundle\Form\Type\ListType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ImageTilesBlockType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('items', ListType::class, [
            'sortable' => true,
            'entry_type' => ImageTilesBlockItemType::class,
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ImageTilesBlock::class,
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'app_image_tiles_block';
    }
}
