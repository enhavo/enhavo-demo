<?php

namespace App\Form\Type\Media;

use Enhavo\Bundle\VueFormBundle\Form\AbstractVueType;
use Enhavo\Bundle\VueFormBundle\Form\VueData;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PictureParameterType extends AbstractVueType
{
    public function __construct(
        #[Autowire('%app_locales%')]
        private readonly array $locales,
        #[Autowire('%locale%')]
        private readonly string $defaultLocale,
    ) {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        foreach ($this->locales as $locale) {
            $key = $builder->getName();
            if ($locale !== $this->defaultLocale) {
                $key .= '_' . $locale;
            }

            $builder->add($locale, TextType::class, [
                'required' => false,
                'label' => $options['label'],
                'property_path' => sprintf('[%s]', $key),
            ]);
        }
    }

    public function buildVueData(FormView $view, VueData $data, array $options): void
    {
        $data->set('translationLocales', $this->locales);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'inherit_data' => true,
            'row_component' => 'form-translation',
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'app_picture_parameter';
    }
}
