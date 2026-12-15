<?php

namespace App\Form\Type\Block;

use App\Entity\Block\FaqBlock;
use Enhavo\Bundle\FormBundle\Form\Type\HeadLineType;
use Enhavo\Bundle\FormBundle\Form\Type\ListType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class FaqBlockType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('headline', HeadLineType::class, [
            'label' => 'Headline',
        ]);
        $builder->add('items', ListType::class, [
            'sortable' => true,
            'entry_type' => FaqBlockItemType::class,
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => FaqBlock::class,
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'app_faq_block';
    }
}
