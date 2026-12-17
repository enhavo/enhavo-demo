<?php

namespace App\Form\Type\Block;

use App\Entity\Block\FaqBlockItem;
use Enhavo\Bundle\FormBundle\Form\Type\PositionType;
use Enhavo\Bundle\FormBundle\Form\Type\WysiwygType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class FaqBlockItemType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('position', PositionType::class, []);
        $builder->add('question', TextType::class, []);
        $builder->add('answer', WysiwygType::class, []);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => FaqBlockItem::class,
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'app_faq_block_item';
    }
}
