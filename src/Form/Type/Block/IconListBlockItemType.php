<?php

namespace App\Form\Type\Block;

use App\Entity\Block\IconListBlockItem;
use Enhavo\Bundle\FormBundle\Form\Type\PositionType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class IconListBlockItemType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('position', PositionType::class, []);
        $builder->add('icon', ChoiceType::class, [
            'choices' => [
                'House' => 'house',
                'Office' => 'office',
                'Culture' => 'culture',
                'Retrofit' => 'retrofit',
                'Interior' => 'interior',
                'Landscape' => 'landscape',
            ],
        ]);
        $builder->add('title', TextType::class, []);
        $builder->add('text', TextType::class, []);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => IconListBlockItem::class,
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'app_icon_list_block_item';
    }
}
