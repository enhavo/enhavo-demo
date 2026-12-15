<?php

namespace App\Form\Type\Block;

use App\Entity\Block\HighlightsBlockItem;
use Enhavo\Bundle\FormBundle\Form\Type\PositionType;
use Enhavo\Bundle\MediaBundle\Form\Type\MediaType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class HighlightsBlockItemType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('position', PositionType::class, []);
        $builder->add('picture', MediaType::class, [
            'label' => 'Picture',
            'help' => 'Supported formats are jpeg, gif, png, webp',
            'multiple' => false,
            'upload' => false,
        ]);
        $builder->add('meta', TextType::class, [
            'label' => 'Location & date',
            'help' => 'e.g. Berlin · 23 Jan 2027 · 18:00',
        ]);
        $builder->add('title', TextType::class, []);
        $builder->add('text', TextType::class, []);
        $builder->add('buttonLabel', TextType::class, []);
        $builder->add('buttonUrl', TextType::class, []);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => HighlightsBlockItem::class,
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'app_highlights_block_item';
    }
}
