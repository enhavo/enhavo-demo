<?php

namespace App\Form\Type\Block;

use App\Entity\Block\HeroBlock;
use Enhavo\Bundle\FormBundle\Form\Type\HeadLineType;
use Enhavo\Bundle\FormBundle\Form\Type\ListType;
use Enhavo\Bundle\FormBundle\Form\Type\WysiwygType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class HeroBlockType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('layout', ChoiceType::class, [
                'expanded' => 1,
                'choices' => [
                    'Centered' => 'center',
                    'Left' => 'left',
                    'Split' => 'split',
                ],
            ])

            ->add('overline', TextType::class, [
            ])

            ->add('headline', HeadLineType::class, [
                'label' => 'Headline',
                'help' => 'Wrap words in *asterisks* to set them in the serif accent font',
            ])

            ->add('text', WysiwygType::class, [
            ])

            ->add('items', ListType::class, [
                'label' => 'Buttons',
                'sortable' => true,
                'entry_type' => HeroBlockItemType::class,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => HeroBlock::class,
        ]);
    }

    public function getBlockPrefix()
    {
        return 'app_hero_block';
    }
}
