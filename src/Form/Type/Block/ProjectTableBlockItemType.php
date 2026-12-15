<?php

namespace App\Form\Type\Block;

use App\Entity\Block\ProjectTableBlockItem;
use Enhavo\Bundle\FormBundle\Form\Type\PositionType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProjectTableBlockItemType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('position', PositionType::class, []);
        $builder->add('project', TextType::class, []);
        $builder->add('city', TextType::class, []);
        $builder->add('type', TextType::class, []);
        $builder->add('area', TextType::class, []);
        $builder->add('status', ChoiceType::class, [
            'choices' => [
                'In planning' => 'planning',
                'Under construction' => 'construction',
                'Completed' => 'completed',
            ],
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ProjectTableBlockItem::class,
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'app_project_table_block_item';
    }
}
