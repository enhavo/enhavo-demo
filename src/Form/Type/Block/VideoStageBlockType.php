<?php

namespace App\Form\Type\Block;

use App\Entity\Block\VideoStageBlock;
use Enhavo\Bundle\MediaBundle\Form\Type\MediaType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class VideoStageBlockType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('videoDesktop', MediaType::class, [
            'label' => 'Video desktop (16:7)',
            'help' => 'Supported formats are mp4',
            'multiple' => false,
            'upload' => false,
        ]);
        $builder->add('videoMobile', MediaType::class, [
            'label' => 'Video mobile (4:5)',
            'help' => 'Supported formats are mp4. Shown on screens up to 767px',
            'multiple' => false,
            'upload' => false,
        ]);
        $builder->add('poster', MediaType::class, [
            'label' => 'Poster',
            'help' => 'Supported formats are jpeg, gif, png, webp',
            'multiple' => false,
            'upload' => false,
        ]);
        $builder->add('description', TextType::class, [
            'help' => 'Short description of the video for screen readers',
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => VideoStageBlock::class,
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'app_video_stage_block';
    }
}
