<?php

namespace App\Form\Type\Block;

use App\Entity\Block\ProjectStackBlockItem;
use Enhavo\Bundle\FormBundle\Form\Type\PositionType;
use Enhavo\Bundle\MediaBundle\Form\Type\MediaType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProjectStackBlockItemType extends AbstractType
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
        $builder->add('title', TextType::class, []);
        $builder->add('meta', TextType::class, []);
        $builder->add('link', TextType::class, []);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ProjectStackBlockItem::class,
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'app_project_stack_block_item';
    }
}
